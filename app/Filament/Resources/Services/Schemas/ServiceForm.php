<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\Service;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make('Service')->persistTabInQueryString()->tabs([
                Tab::make('Présentation')->icon('heroicon-o-document-text')->schema([
                    Section::make()->columns(2)->schema([
                        TextInput::make('titre')->label('Titre')->required()->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        TextInput::make('slug')->label('Adresse de la page')->prefix('/nos-services/')->required()->alphaDash()->unique(ignoreRecord: true)
                            ->helperText('Évitez de la modifier une fois le site en ligne (référencement).'),
                        TextInput::make('resume')->label('Phrase de la carte')->required()->maxLength(160)->columnSpanFull()
                            ->helperText('Affichée sur les cartes de l’accueil et de « Nos services ».'),
                        TextInput::make('sous_titre')->label('Sous-titre de la page')->maxLength(200)->columnSpanFull(),
                        Textarea::make('introduction')->label('Introduction (facultative)')->rows(3)->columnSpanFull(),
                        Textarea::make('quand')->label('Quand nous appeler ?')->rows(3)->columnSpanFull()
                            ->helperText('Les situations dans lesquelles solliciter MAAM.'),
                    ]),
                ]),
                Tab::make('Déroulement et livrables')->icon('heroicon-o-list-bullet')->schema([
                    TextInput::make('etapes_titre')->label('Titre de la section')->placeholder('Deux étapes'),
                    Repeater::make('etapes')->label('Étapes de l’intervention')
                        ->schema([
                            TextInput::make('titre')->label('Titre')->required(),
                            Textarea::make('texte')->label('Ce que nous faisons')->rows(2),
                            Textarea::make('livrable')->label('Ce que vous recevez (livrable)')->rows(2),
                        ])
                        ->itemLabel(fn (array $state) => $state['titre'] ?? null)
                        ->collapsible()->reorderable()->addActionLabel('Ajouter une étape'),
                    Textarea::make('bon_a_savoir')->label('Bon à savoir : limites de la prestation')->rows(3),
                ]),
                Tab::make('Compléments')->icon('heroicon-o-plus-circle')->schema([
                    Section::make('Sections facultatives')->description('Laissées vides, elles ne s’affichent pas sur le site.')->schema([
                        Repeater::make('problematiques')->label('Problématiques rencontrées')
                            ->simple(TextInput::make('texte')->required())->addActionLabel('Ajouter une problématique')->defaultItems(0),
                        Repeater::make('profils')->label('Profils concernés')
                            ->simple(TextInput::make('texte')->required())->addActionLabel('Ajouter un profil')->defaultItems(0),
                        Repeater::make('faq')->label('Questions fréquentes')
                            ->schema([
                                TextInput::make('question')->required(),
                                Textarea::make('reponse')->label('Réponse')->rows(3)->required(),
                            ])
                            ->itemLabel(fn (array $state) => $state['question'] ?? null)
                            ->collapsible()->defaultItems(0)->addActionLabel('Ajouter une question'),
                    ]),
                ]),
                Tab::make('Image et affichage')->icon('heroicon-o-photo')->schema([
                    Section::make()->columns(2)->schema([
                        FileUpload::make('image')->label('Photo')->image()->disk('public')->directory('services')
                            ->imageEditor()->maxSize(8192)->columnSpanFull()
                            ->automaticallyResizeImagesToWidth('1920')
                            ->helperText('Photo réelle d’ouvrage ou de chantier, format paysage.'),
                        Select::make('icone')->label('Pictogramme')->options(Service::ICONES)->required(),
                        TextInput::make('ordre')->label('Ordre d’affichage')->numeric()->default(10),
                        Toggle::make('est_publie')->label('Publié sur le site')->default(true),
                        Toggle::make('est_principal')->label('Prestation principale (affichée sur l’accueil)')->default(true),
                    ]),
                ]),
                Tab::make('Référencement')->icon('heroicon-o-magnifying-glass')->schema([
                    TextInput::make('seo_titre')->label('Titre pour Google')->maxLength(70)
                        ->helperText('60 à 70 caractères. Exemple : Diagnostic structurel à Dakar.'),
                    Textarea::make('seo_description')->label('Description pour Google')->rows(3)->maxLength(170)
                        ->helperText('140 à 160 caractères.'),
                ]),
            ]),
        ]);
    }
}
