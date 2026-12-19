<?php

namespace App\Filament\Resources\Demandes\Pages;

use App\Filament\Resources\Demandes\DemandeResource;
use App\Filament\Resources\Demandes\Tables\DemandesTable;
use App\Models\Demande;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListDemandes extends ListRecords
{
    protected static string $resource = DemandeResource::class;

    public function getTitle(): string
    {
        return 'Demandes d’avis';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exporter')->label('Exporter tout (CSV)')->icon('heroicon-o-arrow-down-tray')->color('gray')
                ->action(fn () => DemandesTable::exporterCsv(Demande::query()->latest()->get())),
        ];
    }

    public function getTabs(): array
    {
        $tabs = ['toutes' => Tab::make('Toutes')];
        foreach (Demande::STATUTS as $cle => $libelle) {
            $tabs[$cle] = Tab::make($libelle)
                ->badge(Demande::query()->where('statut', $cle)->count())
                ->modifyQueryUsing(fn (Builder $q) => $q->where('statut', $cle));
        }

        return $tabs;
    }
}
