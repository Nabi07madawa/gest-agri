<?php

namespace App\Filament\Widgets;

use App\Models\Finance;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceOverview extends BaseWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $revenus = Finance::where('type', 'Revenu')->sum('montant');
        $depenses = Finance::where('type', 'Dépense')->sum('montant');
        $benefice = $revenus - $depenses;

        return [
            Stat::make('Revenus', number_format($revenus, 0, ',', ' ') . ' FCFA')
                ->description('Total des ventes')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Dépenses', number_format($depenses, 0, ',', ' ') . ' FCFA')
                ->description('Total des coûts')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
            Stat::make('Bénéfice', number_format($benefice, 0, ',', ' ') . ' FCFA')
                ->description($benefice >= 0 ? 'Résultat positif' : 'Résultat négatif')
                ->descriptionIcon($benefice >= 0 ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-circle')
                ->color($benefice >= 0 ? 'success' : 'danger'),
        ];
    }
}
