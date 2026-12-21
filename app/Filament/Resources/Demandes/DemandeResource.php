<?php

namespace App\Filament\Resources\Demandes;

use App\Filament\Resources\Demandes\Pages\ListDemandes;
use App\Filament\Resources\Demandes\Pages\ViewDemande;
use App\Filament\Resources\Demandes\Tables\DemandesTable;
use App\Models\Demande;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DemandeResource extends Resource
{
    protected static ?string $model = Demande::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $modelLabel = 'demande d’avis';

    protected static ?string $pluralModelLabel = 'demandes d’avis';

    protected static ?string $navigationLabel = 'Demandes d’avis';

    public static function getBreadcrumb(): string
    {
        return 'Demandes d’avis';
    }

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getNavigationBadge(): ?string
    {
        $n = Demande::query()->where('statut', 'nouvelle')->count();

        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference', 'nom', 'email', 'telephone', 'adresse_batiment'];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** Formulaire de suivi : seuls le statut et les notes internes sont modifiables. */
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('statut')->label('Statut')->options(Demande::STATUTS)->required()->native(false),
            Textarea::make('notes_internes')->label('Notes internes')->rows(6)
                ->helperText('Visibles uniquement dans l’administration.'),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Demande')->columnSpan(2)->schema([
                Grid::make(2)->schema([
                    TextEntry::make('motif')->label('Motif')->formatStateUsing(fn ($state, Demande $r) => $r->motifLibelle())->badge(),
                    TextEntry::make('type_ouvrage')->label('Type d’ouvrage')->formatStateUsing(fn ($state, Demande $r) => $r->typeOuvrageLibelle()),
                    TextEntry::make('adresse_batiment')->label('Adresse du bâtiment')->placeholder('Non précisée')->columnSpanFull(),
                    TextEntry::make('service.titre')->label('Prestation associée')->placeholder('Non déterminée'),
                    TextEntry::make('created_at')->label('Reçue le')->dateTime('d/m/Y à H:i', 'Africa/Dakar'),
                ]),
                TextEntry::make('message')->label('Message')->prose()->extraAttributes(['style' => 'white-space: pre-line']),
                ViewEntry::make('photos')->label('Photos jointes')->view('filament.demande-photos'),
            ]),
            Section::make('Contact')->columnSpan(1)->schema([
                TextEntry::make('nom')->label('Nom et prénom')->weight('bold'),
                TextEntry::make('telephone')->label('Téléphone')->url(fn (Demande $r) => 'tel:'.preg_replace('/[^0-9+]/', '', $r->telephone))->copyable(),
                TextEntry::make('email')->label('E-mail')->url(fn (Demande $r) => 'mailto:'.$r->email)->copyable(),
                TextEntry::make('whatsapp')->label('WhatsApp')->state('Ouvrir la conversation')
                    ->url(fn (Demande $r) => 'https://wa.me/'.ltrim(preg_replace('/\D/', '', $r->telephone), '0'), true),
                TextEntry::make('statut')->label('Statut')->formatStateUsing(fn ($state) => Demande::STATUTS[$state] ?? $state)->badge()
                    ->color(fn ($state) => DemandesTable::couleurStatut($state)),
                TextEntry::make('notes_internes')->label('Notes internes')->placeholder('Aucune note')->extraAttributes(['style' => 'white-space: pre-line']),
                TextEntry::make('envoi')->label('Transmission')
                    ->state(fn (Demande $r) => ($r->email_maam_envoye ? 'E-mail MAAM envoyé' : 'E-mail MAAM non envoyé').' · '.($r->accuse_envoye ? 'accusé envoyé' : 'accusé non envoyé')),
                TextEntry::make('consentement_at')->label('Consentement')->dateTime('d/m/Y H:i', 'Africa/Dakar'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return DemandesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDemandes::route('/'),
            'view' => ViewDemande::route('/{record}'),
        ];
    }
}
