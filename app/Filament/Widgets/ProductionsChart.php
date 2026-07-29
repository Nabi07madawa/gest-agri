<?php

namespace App\Filament\Widgets;

use App\Models\Production;
use Filament\Widgets\ChartWidget;

class ProductionsChart extends ChartWidget
{
    protected ?string $heading = 'Productions par campagne';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $productions = Production::selectRaw('campagne, SUM(quantite) as total')
            ->groupBy('campagne')
            ->orderBy('campagne')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Quantité produite',
                    'data' => $productions->pluck('total')->toArray(),
                    'backgroundColor' => '#009A44',
                    'borderColor' => '#009A44',
                ],
            ],
            'labels' => $productions->pluck('campagne')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
