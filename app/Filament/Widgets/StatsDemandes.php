<?php

namespace App\Filament\Widgets;

use App\Models\Demande;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsDemandes extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $parStatut = Demande::query()->selectRaw('statut, count(*) as n')->groupBy('statut')->pluck('n', 'statut');
        $ceMois = Demande::query()->where('created_at', '>=', now()->startOfMonth())->count();

        return [
            Stat::make('Demandes reçues', Demande::query()->count())->description("{$ceMois} ce mois-ci")->icon('heroicon-o-inbox-arrow-down'),
            Stat::make('En attente', $parStatut['nouvelle'] ?? 0)->description('Nouvelles, à traiter')->color('danger')->icon('heroicon-o-bell-alert'),
            Stat::make('En cours', $parStatut['en_cours'] ?? 0)->color('warning')->icon('heroicon-o-arrow-path'),
            Stat::make('Traitées', ($parStatut['traitee'] ?? 0) + ($parStatut['cloturee'] ?? 0))->description(($parStatut['cloturee'] ?? 0).' clôturées')->color('success')->icon('heroicon-o-check-circle'),
        ];
    }
}
