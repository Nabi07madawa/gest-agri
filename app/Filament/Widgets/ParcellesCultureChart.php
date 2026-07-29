<?php

namespace App\Filament\Widgets;

use App\Models\Parcelle;
use Filament\Widgets\ChartWidget;

class ParcellesCultureChart extends ChartWidget
{
    protected ?string $heading = 'Répartition des cultures';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $cultures = Parcelle::selectRaw('culture, COUNT(*) as total')
            ->whereNotNull('culture')
            ->groupBy('culture')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Parcelles',
                    'data' => $cultures->pluck('total')->toArray(),
                    'backgroundColor' => ['#FF8200', '#009A44', '#FFB84D', '#00C853', '#FF6D00', '#4CAF50'],
                ],
            ],
            'labels' => $cultures->pluck('culture')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
