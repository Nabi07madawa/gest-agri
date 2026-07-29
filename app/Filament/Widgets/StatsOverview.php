<?php

namespace App\Filament\Widgets;

use App\Models\Cooperative;
use App\Models\Intrant;
use App\Models\Parcelle;
use App\Models\Partenaire;
use App\Models\Producteur;
use App\Models\Production;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Producteurs', Producteur::count())
                ->description('Total enregistrés')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Parcelles', Parcelle::count())
                ->description(Parcelle::sum('superficie') . ' ha total')
                ->descriptionIcon('heroicon-m-map')
                ->color('info'),
            Stat::make('Coopératives', Cooperative::count())
                ->description('Organisations actives')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('warning'),
            Stat::make('Productions', Production::count())
                ->description(Production::sum('quantite') . ' récoltés')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('success'),
            Stat::make('Intrants', Intrant::count())
                ->description('Types en stock')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('danger'),
            Stat::make('Partenaires', Partenaire::count())
                ->description('Collaborateurs')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('info'),
        ];
    }
}
