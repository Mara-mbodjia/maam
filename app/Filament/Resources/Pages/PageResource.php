<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $modelLabel = 'page';

    protected static ?string $navigationLabel = 'Pages';

    protected static string|\UnitEnum|null $navigationGroup = 'Contenu du site';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        $estPage = fn (string ...$cles) => fn (?Page $record) => in_array($record?->cle, $cles, true);
        $image = fn (string $champ, string $label) => FileUpload::make($champ)->label($label)->image()->disk('public')->directory('pages')
            ->imageEditor()->maxSize(8192)->automaticallyResizeImagesToWidth('1920');

        return $schema->columns(1)->components([
            Section::make('En-tête de la page')->columns(2)->schema([
                TextInput::make('titre')->label('Titre principal (H1)')->required()->columnSpanFull(),
                TextInput::make('contenu.hero_alt')->label('Description de la photo (accessibilité)')->columnSpanFull()->visible($estPage('accueil')),
                Textarea::make('sous_titre')->label('Sous-titre')->rows(2)->columnSpanFull()
                    ->hidden($estPage('mentions-legales', 'politique-de-confidentialite')),
                $image('image', 'Photo d’en-tête')->columnSpanFull()
                    ->hidden($estPage('mentions-legales', 'politique-de-confidentialite', 'demander-un-avis')),
            ]),

            // ---- Accueil
            Section::make('Bloc « bâtiment existant »')->visible($estPage('accueil'))->schema([
                TextInput::make('contenu.expertise.titre')->label('Titre'),
                Textarea::make('contenu.expertise.texte')->label('Texte')->rows(4),
                $image('contenu.expertise.image', 'Photo'),
                TextInput::make('contenu.expertise.image_alt')->label('Description de la photo (accessibilité)'),
            ]),
            Section::make('Bloc « Nos services »')->visible($estPage('accueil'))->schema([
                TextInput::make('contenu.services.titre')->label('Titre'),
            ])->description('Les cartes affichées sont les services publiés marqués « prestation principale ».'),
            Section::make('Réhabilitation : avant / pendant / après')->visible($estPage('accueil'))->columns(3)->schema([
                Toggle::make('contenu.rehabilitation.afficher')->label('Afficher cette section')->columnSpanFull(),
                TextInput::make('contenu.rehabilitation.surtitre')->label('Surtitre'),
                TextInput::make('contenu.rehabilitation.titre')->label('Titre')->columnSpan(2),
                Textarea::make('contenu.rehabilitation.texte')->label('Texte')->rows(3)->columnSpanFull(),
                $image('contenu.rehabilitation.avant', 'Photo « avant »'),
                $image('contenu.rehabilitation.pendant', 'Photo « pendant »'),
                $image('contenu.rehabilitation.apres', 'Photo « après »'),
                TextInput::make('contenu.rehabilitation.galerie_titre')->label('Titre de la galerie')->columnSpanFull(),
                Repeater::make('contenu.rehabilitation.galerie')->label('Galerie de photos')->columnSpanFull()->grid(2)->schema([
                    $image('image', 'Photo')->required(),
                    TextInput::make('legende')->label('Légende (lieu, sujet)')->required(),
                ])->maxItems(8)->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['legende'] ?? null),
                Textarea::make('contenu.rehabilitation.legende')->label('Légende (source des photos)')->rows(2)->columnSpanFull(),
            ]),
            Section::make('Pourquoi MAAM')->visible($estPage('accueil'))->schema([
                TextInput::make('contenu.pourquoi.titre')->label('Titre'),
                Repeater::make('contenu.pourquoi.items')->label('Arguments')->schema([
                    TextInput::make('titre')->required(),
                    Textarea::make('texte')->rows(2),
                ])->maxItems(3)->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['titre'] ?? null),
            ]),
            Section::make('La fondatrice (accueil)')->visible($estPage('accueil'))->schema([
                TextInput::make('contenu.fondatrice.titre')->label('Surtitre'),
                Textarea::make('contenu.fondatrice.texte')->label('Présentation courte (3 lignes)')->rows(3),
            ])->description('Nom, fonction et photo : menu Paramètres.'),
            Section::make('Bandeau final')->visible($estPage('accueil'))->columns(2)->schema([
                TextInput::make('contenu.bandeau.titre')->label('Titre'),
                TextInput::make('contenu.bandeau.texte')->label('Texte'),
            ]),

            // ---- Qui sommes-nous
            Section::make('Notre mission')->visible($estPage('qui-sommes-nous'))->schema([
                TextInput::make('contenu.mission.titre')->label('Surtitre'),
                TextInput::make('contenu.mission.accroche')->label('Accroche'),
                Textarea::make('contenu.mission.texte')->label('Texte')->rows(4),
            ]),
            Section::make('La fondatrice')->visible($estPage('qui-sommes-nous'))->schema([
                TextInput::make('contenu.fondatrice.titre')->label('Surtitre'),
                Textarea::make('contenu.fondatrice.texte')->label('Parcours')->rows(5),
            ]),
            Section::make('Notre méthode')->visible($estPage('qui-sommes-nous'))->schema([
                TextInput::make('contenu.methode.titre')->label('Titre'),
                Repeater::make('contenu.methode.etapes')->label('Étapes')->simple(Textarea::make('texte')->rows(2)->required())->reorderable(),
            ]),
            Section::make('Nos valeurs')->visible($estPage('qui-sommes-nous'))->schema([
                TextInput::make('contenu.valeurs.titre')->label('Titre'),
                Repeater::make('contenu.valeurs.items')->label('Valeurs')->schema([
                    TextInput::make('titre')->required(),
                    Textarea::make('texte')->rows(2),
                ])->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['titre'] ?? null),
            ]),
            Section::make('Zone d’intervention')->visible($estPage('qui-sommes-nous'))->schema([
                TextInput::make('contenu.zone.titre')->label('Titre'),
                Textarea::make('contenu.zone.texte')->label('Texte')->rows(3),
            ]),

            // ---- Nos services
            Section::make('Textes de la page')->visible($estPage('nos-services'))->schema([
                Textarea::make('contenu.introduction')->label('Introduction')->rows(3),
                Textarea::make('contenu.phrase_bas')->label('Phrase sous les cartes')->rows(2),
            ]),

            // ---- Demander un avis
            Section::make('Page « Demander un avis »')->visible($estPage('demander-un-avis'))->schema([
                Repeater::make('contenu.processus')->label('Processus de prise de contact')->schema([
                    TextInput::make('titre')->required(),
                    TextInput::make('texte'),
                ])->maxItems(4)->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['titre'] ?? null),
                TextInput::make('contenu.message_succes')->label('Message après envoi'),
                TextInput::make('contenu.mention')->label('Mention sous le formulaire'),
                TextInput::make('contenu.joindre_titre')->label('Titre du bloc coordonnées'),
            ])->description('Téléphone, WhatsApp, e-mail et adresse : menu Paramètres.'),

            // ---- Pages légales
            Section::make('Contenu')->visible($estPage('mentions-legales', 'politique-de-confidentialite'))->schema([
                RichEditor::make('contenu.html')->label('Texte')
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
            ]),

            Section::make('Référencement (Google)')->columns(1)->collapsed()->schema([
                TextInput::make('seo_titre')->label('Titre pour Google')->maxLength(70)->helperText('60 à 70 caractères.'),
                Textarea::make('seo_description')->label('Description pour Google')->rows(2)->maxLength(170)->helperText('140 à 160 caractères.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                TextColumn::make('nom')->label('Page')->weight('bold'),
                TextColumn::make('titre')->label('Titre affiché')->limit(60),
                TextColumn::make('updated_at')->label('Modifiée le')->dateTime('d/m/Y H:i', 'Africa/Dakar'),
            ])
            ->recordActions([
                Action::make('voir')->label('Voir')->icon('heroicon-o-eye')->url(fn (Page $r) => self::urlPublique($r), true),
                EditAction::make(),
            ]);
    }

    public static function urlPublique(Page $page): string
    {
        return match ($page->cle) {
            'accueil' => route('accueil'),
            'qui-sommes-nous' => route('qui-sommes-nous'),
            'nos-services' => route('services'),
            'demander-un-avis' => route('demande'),
            'mentions-legales' => route('mentions-legales'),
            default => route('confidentialite'),
        };
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
