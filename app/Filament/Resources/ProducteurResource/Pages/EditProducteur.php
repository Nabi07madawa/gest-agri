<?php

namespace App\Filament\Resources\ProducteurResource\Pages;

use App\Filament\Resources\ProducteurResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProducteur extends EditRecord
{
    protected static string $resource = ProducteurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportPdf')
                ->label('Fiche PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->url(fn () => route('pdf.fiche-producteur', $this->record), shouldOpenInNewTab: true),
            Actions\DeleteAction::make(),
        ];
    }
}
