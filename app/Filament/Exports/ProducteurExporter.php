<?php

namespace App\Filament\Exports;

use App\Models\Producteur;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ProducteurExporter extends Exporter
{
    protected static ?string $model = Producteur::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nom'),
            ExportColumn::make('prenom'),
            ExportColumn::make('genre'),
            ExportColumn::make('date_naissance'),
            ExportColumn::make('numero_cni')->label('N° CNI'),
            ExportColumn::make('telephone'),
            ExportColumn::make('email'),
            ExportColumn::make('adresse'),
            ExportColumn::make('statut'),
            ExportColumn::make('cooperative.nom')->label('Coopérative'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'L\'export des producteurs est terminé. ' . number_format($export->successful_rows) . ' lignes exportées.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' lignes ont échoué.';
        }

        return $body;
    }
}
