<?php

namespace App\Filament\Resources\ParcelleResource\Pages;

use App\Filament\Resources\ParcelleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParcelle extends EditRecord
{
    protected static string $resource = ParcelleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
