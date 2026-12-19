<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** Coordonnées, e-mail de réception, réseaux, fondatrice, plaquette, référencement. */
class Parametres extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Paramètres';

    protected static ?string $title = 'Paramètres du site';

    protected static string|\UnitEnum|null $navigationGroup = 'Réglages';

    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::query()->firstOrCreate([])->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make('Paramètres')->persistTabInQueryString()->tabs([
                Tab::make('Coordonnées')->icon('heroicon-o-phone')->columns(2)->schema([
                    TextInput::make('telephone')->label('Téléphone')->tel()->placeholder('+221 77 000 00 00')
                        ->helperText('Bouton « Appeler » sur mobile. Laisser vide tant que le numéro n’est pas attribué.'),
                    TextInput::make('whatsapp')->label('Numéro WhatsApp')->tel()->placeholder('+221 77 000 00 00')
                        ->helperText('Bouton WhatsApp : ouvre une conversation avec ce numéro.'),
                    TextInput::make('email_contact')->label('E-mail affiché sur le site')->email(),
                    TextInput::make('email_reception')->label('E-mail de réception des demandes')->email()
                        ->helperText('Les demandes d’avis et leurs photos sont envoyées à cette adresse.'),
                    TextInput::make('adresse')->label('Adresse')->required(),
                    TextInput::make('carte_recherche')->label('Recherche pour la carte')->helperText('Adresse ou coordonnées GPS (ex. 14.75,-17.47).'),
                    TextInput::make('delai_reponse')->label('Délai de réponse annoncé')->placeholder('Ex. : sous 48 heures ouvrées')
                        ->helperText('Affiché sur la page « Demander un avis » s’il est renseigné.'),
                    TextInput::make('linkedin_url')->label('Page LinkedIn')->url()->placeholder('https://www.linkedin.com/company/…'),
                ]),
                Tab::make('Fondatrice')->icon('heroicon-o-user')->columns(2)->schema([
                    TextInput::make('fondatrice_nom')->label('Nom')->required(),
                    TextInput::make('fondatrice_titre')->label('Fonction')->required(),
                    FileUpload::make('fondatrice_photo')->label('Photo professionnelle')->image()->disk('public')->directory('fondatrice')
                        ->imageEditor()->imageAspectRatio('4:5')->automaticallyResizeImagesToWidth('1200')->maxSize(8192)->columnSpanFull(),
                ]),
                Tab::make('Plaquette')->icon('heroicon-o-document-arrow-down')->schema([
                    FileUpload::make('plaquette_path')->label('Plaquette de présentation (PDF)')->disk('public')->directory('documents')
                        ->acceptedFileTypes(['application/pdf'])->maxSize(20480)->downloadable()->openable()
                        ->helperText('Le lien de téléchargement apparaît dans le pied de page dès qu’un fichier est déposé. Déposer un nouveau fichier remplace l’ancien.'),
                ]),
                Tab::make('Référencement')->icon('heroicon-o-magnifying-glass')->schema([
                    TextInput::make('seo_titre_defaut')->label('Titre par défaut')->maxLength(70),
                    Textarea::make('seo_description_defaut')->label('Description par défaut')->rows(3)->maxLength(170),
                    FileUpload::make('seo_image')->label('Image de partage (réseaux sociaux, 1200 × 630)')->image()->disk('public')->directory('seo'),
                    TextInput::make('google_verification')->label('Code de vérification Google Search Console')
                        ->helperText('Contenu de la balise « google-site-verification ».'),
                ]),
                Tab::make('Mesure d’audience')->icon('heroicon-o-chart-bar')->schema([
                    Section::make()->description('Outil respectueux de la vie privée (Plausible ou Umami). Il n’est chargé qu’après l’accord du visiteur. Laisser vide pour désactiver.')->schema([
                        TextInput::make('analytics_script_url')->label('Adresse du script')->url()->placeholder('https://plausible.io/js/script.js'),
                        TextInput::make('analytics_domaine')->label('Domaine (Plausible) ou identifiant du site (Umami)'),
                    ]),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([Action::make('save')->label('Enregistrer')->submit('save')->keyBindings(['mod+s'])]),
                ]),
        ]);
    }

    public function save(): void
    {
        $settings = SiteSetting::query()->firstOrCreate([]);
        $settings->fill($this->form->getState())->save();

        Notification::make()->success()->title('Paramètres enregistrés')->send();
    }
}
