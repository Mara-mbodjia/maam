<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Demandes\DemandeResource;
use App\Models\Demande;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class DernieresDemandes extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Dernières demandes';

    public function table(Table $table): Table
    {
        return $table
            ->query(Demande::query()->latest()->limit(8))
            ->paginated(false)
            ->columns([
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i', 'Africa/Dakar'),
                TextColumn::make('nom')->label('Demandeur')->weight('bold'),
                TextColumn::make('motif')->label('Motif')->formatStateUsing(fn ($s, Demande $r) => $r->motifLibelle()),
                TextColumn::make('statut')->label('Statut')->badge()->formatStateUsing(fn ($s) => Demande::STATUTS[$s] ?? $s)
                    ->color(fn ($s) => \App\Filament\Resources\Demandes\Tables\DemandesTable::couleurStatut($s)),
            ])
            ->recordActions([
                Action::make('ouvrir')->label('Ouvrir')->url(fn (Demande $r) => DemandeResource::getUrl('view', ['record' => $r])),
            ]);
    }
}
