<?php

namespace App\Filament\Widgets;

use App\Models\Finance;
use Filament\Widgets\ChartWidget;

class FinanceChart extends ChartWidget
{
    protected ?string $heading = 'Revenus vs Dépenses par campagne';

    protected static ?int $sort = 5;

    protected function getData(): array
    {
        $campagnes = Finance::distinct()->orderBy('campagne')->pluck('campagne');

        $revenus = [];
        $depenses = [];

        foreach ($campagnes as $campagne) {
            $revenus[] = Finance::where('campagne', $campagne)->where('type', 'Revenu')->sum('montant');
            $depenses[] = Finance::where('campagne', $campagne)->where('type', 'Dépense')->sum('montant');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenus',
                    'data' => $revenus,
                    'backgroundColor' => '#009A44',
                    'borderColor' => '#009A44',
                ],
                [
                    'label' => 'Dépenses',
                    'data' => $depenses,
                    'backgroundColor' => '#FF8200',
                    'borderColor' => '#FF8200',
                ],
            ],
            'labels' => $campagnes->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
