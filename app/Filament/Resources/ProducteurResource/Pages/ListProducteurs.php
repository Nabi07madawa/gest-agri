<?php

namespace App\Filament\Resources\ProducteurResource\Pages;

use App\Filament\Exports\ProducteurExporter;
use App\Filament\Resources\ProducteurResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProducteurs extends ListRecords
{
    protected static string $resource = ProducteurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportPdfListe')
                ->label('PDF Liste')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->url(route('pdf.liste-producteurs'), shouldOpenInNewTab: true),
            Actions\ExportAction::make()
                ->exporter(ProducteurExporter::class)
                ->label('Exporter CSV'),
            Actions\CreateAction::make(),
        ];
    }
}
