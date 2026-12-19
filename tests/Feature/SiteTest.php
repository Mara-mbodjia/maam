<?php

namespace Tests\Feature;

use App\Mail\AccuseReceptionMail;
use App\Mail\NouvelleDemandeMail;
use App\Models\Demande;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        SiteSetting::query()->first()->update(['email_reception' => 'reception@maam.test']);
    }

    public function test_toutes_les_pages_repondent(): void
    {
        foreach (['/', '/qui-sommes-nous', '/nos-services', '/nos-services/diagnostic-structurel', '/nos-services/restructuration',
            '/nos-services/surelevation-et-extension', '/nos-services/capacite-structurelle', '/nos-services/renforcement-structurel',
            '/nos-services/etudes-de-structures-neuves', '/demander-un-avis', '/mentions-legales', '/politique-de-confidentialite',
            '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/page-inexistante')->assertNotFound();
    }

    public function test_structures_neuves_pas_sur_l_accueil(): void
    {
        $this->get('/')->assertDontSee('Concevoir la structure de vos bâtiments neufs')->assertSee('Diagnostic structurel');
    }

    private function donnees(array $surcharge = []): array
    {
        return array_merge([
            '_jeton' => Crypt::encryptString((string) now()->subMinute()->timestamp),
            'nom' => 'Awa Diop',
            'telephone' => '+221 77 123 45 67',
            'email' => 'awa@example.com',
            'type_ouvrage' => 'villa',
            'adresse_batiment' => 'Mermoz, Dakar',
            'motif' => 'fissures',
            'message' => 'Des fissures sont apparues sur un mur porteur du salon.',
            'photos' => [UploadedFile::fake()->image('mur.jpg', 1200, 900), UploadedFile::fake()->image('detail.png', 800, 600)],
            'consentement' => '1',
        ], $surcharge);
    }

    public function test_demande_envoyee_enregistree_et_accusee(): void
    {
        Mail::fake();

        $this->post('/demander-un-avis', $this->donnees())->assertRedirect()->assertSessionHas('demande_envoyee');

        $demande = Demande::query()->with('photos')->sole();
        $this->assertSame('nouvelle', $demande->statut);
        $this->assertTrue($demande->email_maam_envoye);
        $this->assertSame('diagnostic-structurel', $demande->service->slug);
        $this->assertCount(2, $demande->photos);
        Storage::disk('local')->assertExists($demande->photos[0]->path);
        Mail::assertSent(NouvelleDemandeMail::class, fn ($m) => $m->hasTo('reception@maam.test') && count($m->attachments()) === 2);
        Mail::assertSent(AccuseReceptionMail::class, fn ($m) => $m->hasTo('awa@example.com'));
    }

    public function test_pas_de_confirmation_si_l_envoi_echoue(): void
    {
        SiteSetting::query()->first()->update(['email_reception' => null]);
        config(['maam.email_reception' => null]);

        $this->post('/demander-un-avis', $this->donnees())->assertSessionHas('echec_envoi')->assertSessionMissing('demande_envoyee');
        $this->assertFalse(Demande::query()->sole()->email_maam_envoye);
    }

    public function test_photos_obligatoires_et_limitees_a_cinq(): void
    {
        Mail::fake();
        $this->post('/demander-un-avis', $this->donnees(['photos' => []]))->assertSessionHasErrors('photos');
        $six = array_map(fn ($i) => UploadedFile::fake()->image("p{$i}.jpg", 400, 400), range(1, 6));
        $this->post('/demander-un-avis', $this->donnees(['photos' => $six]))->assertSessionHasErrors('photos');
        $this->post('/demander-un-avis', $this->donnees(['photos' => [UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf')]]))->assertSessionHasErrors('photos.0');
        $this->assertSame(0, Demande::query()->count());
    }

    public function test_anti_spam(): void
    {
        Mail::fake();
        $this->post('/demander-un-avis', $this->donnees(['site_web' => 'http://spam']))->assertSessionHasErrors('formulaire');
        $this->post('/demander-un-avis', $this->donnees(['_jeton' => Crypt::encryptString((string) now()->timestamp)]))->assertSessionHasErrors('formulaire');
        $this->post('/demander-un-avis', $this->donnees(['consentement' => null]))->assertSessionHasErrors('consentement');
        Mail::assertNothingSent();
    }

    public function test_admin_protege(): void
    {
        $this->get('/admin')->assertRedirect();
    }
}
