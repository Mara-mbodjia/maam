<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Corrections demandées par MAAM le 21/12/2026, appliquées à un site déjà en ligne
 * (le seeder ne remplace pas un contenu existant). Sans effet sur une base vide.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes', fn (Blueprint $table) => $table->string('adresse_batiment')->nullable()->change());

        // Coordonnées et fondatrice
        DB::table('site_settings')->whereNull('email_contact')->update(['email_contact' => 'contact@maam-ingenierie.sn']);
        DB::table('site_settings')->where('fondatrice_nom', 'Ndella Diakhaté Mbodji')->update(['fondatrice_nom' => 'Ndella Diakhate Mbodji']);
        DB::table('site_settings')->where('fondatrice_titre', 'Ingénieure structure, gérante')->update(['fondatrice_titre' => 'Ingénieure en calcul de structures · Gérante']);

        // Photos d'illustration livrées avec le site (dossier « site/ »)
        DB::table('site_settings')->where('seo_image', 'like', 'site/%')->update(['seo_image' => null]);
        DB::table('services')->where('image', 'like', 'site/%')->update(['image' => null]);
        DB::table('pages')->where('image', 'like', 'site/%')->update(['image' => null]);

        foreach (DB::table('pages')->get() as $page) {
            $contenu = $this->corriger(json_decode($page->contenu ?? '[]', true) ?? []);
            if ($page->cle === 'accueil') {
                unset($contenu['hero_alt'], $contenu['expertise']['image_alt'], $contenu['rehabilitation']['legende'],
                    $contenu['rehabilitation']['galerie'], $contenu['rehabilitation']['galerie_titre']);
                $contenu['rehabilitation']['afficher'] = false;
            }
            DB::table('pages')->where('id', $page->id)->update([
                'contenu' => json_encode($contenu, JSON_UNESCAPED_UNICODE),
                'seo_description' => $this->texte($page->seo_description),
            ]);
        }

        Storage::disk('public')->deleteDirectory('site');
        Cache::forget('site_settings');
    }

    private function corriger(array $valeurs): array
    {
        foreach ($valeurs as $cle => $valeur) {
            if (is_array($valeur)) {
                $valeurs[$cle] = $this->corriger($valeur);
            } elseif (is_string($valeur)) {
                $valeurs[$cle] = str_starts_with($valeur, 'site/') ? null : $this->texte($valeur);
            }
        }

        return $valeurs;
    }

    private function texte(?string $texte): ?string
    {
        if ($texte === null) {
            return null;
        }
        $email = '<a href="mailto:contact@maam-ingenierie.sn">contact@maam-ingenierie.sn</a>';
        $texte = preg_replace('#<p><strong>Texte provisoire.*?</strong></p>\s*#u', '', $texte);

        return strtr($texte, [
            'Diakhaté' => 'Diakhate',
            'ingénieure structure' => 'ingénieure en calcul de structures',
            'NINEA : [à compléter]<br>RCCM : [à compléter]<br>Téléphone : [à compléter]<br>E-mail : [à compléter]' => "E-mail : {$email}",
            '[Nom de l’hébergeur, adresse et téléphone à compléter]' => 'WANEKOO GROUP SAS (Wanekoo)<br>Deuxième étage, Ilot 13/V, 11500 Hann Mariste, Sénégal<br>Téléphone : +221 33 861 40 95<br>Site : <a href="https://www.wanekoo.com">www.wanekoo.com</a>',
            '[hébergeur à compléter]' => 'Wanekoo',
            '[e-mail à compléter]' => $email,
            '[Durée à définir par MAAM INGÉNIERIE, par exemple trois ans après le dernier contact.]' => 'Vos données sont conservées pendant la durée nécessaire au traitement de votre demande. Vous pouvez demander leur suppression à tout moment.',
            'adresse du bâtiment, motif, message et photos jointes.' => 'motif et message, ainsi que l’adresse du bâtiment et les photos si vous choisissez de les transmettre.',
        ]);
    }

    public function down(): void
    {
        // Corrections de contenu : pas de retour en arrière.
    }
};
