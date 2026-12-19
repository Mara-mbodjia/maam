<?php

namespace App\Filament\Widgets;

use App\Models\Demande;
use Filament\Widgets\ChartWidget;

class DemandesParMois extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Demandes sur 12 mois';

    protected function getData(): array
    {
        $mois = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $donnees = $mois->map(fn ($m) => Demande::query()->whereBetween('created_at', [$m, $m->copy()->endOfMonth()])->count());

        return [
            'datasets' => [['label' => 'Demandes', 'data' => $donnees, 'borderColor' => '#09273F', 'backgroundColor' => 'rgba(9,39,63,.08)', 'fill' => true]],
            'labels' => $mois->map(fn ($m) => $m->locale('fr')->isoFormat('MMM YY')),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
