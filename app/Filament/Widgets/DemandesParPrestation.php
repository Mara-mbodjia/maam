<?php

namespace App\Filament\Widgets;

use App\Models\Demande;
use Filament\Widgets\ChartWidget;

class DemandesParPrestation extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Demandes par motif / prestation';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $compte = Demande::query()->selectRaw('motif, count(*) as n')->groupBy('motif')->pluck('n', 'motif');

        return [
            'datasets' => [[
                'label' => 'Demandes',
                'data' => collect(Demande::MOTIFS)->keys()->map(fn ($m) => $compte[$m] ?? 0)->values(),
                'backgroundColor' => '#B4532A',
            ]],
            'labels' => collect(Demande::MOTIFS)->map(fn ($m) => $m[0])->values(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y', 'plugins' => ['legend' => ['display' => false]], 'scales' => ['x' => ['ticks' => ['precision' => 0]]]];
    }
}
