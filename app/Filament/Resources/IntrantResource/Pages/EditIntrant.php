<?php

namespace App\Filament\Resources\IntrantResource\Pages;

use App\Filament\Resources\IntrantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIntrant extends EditRecord
{
    protected static string $resource = IntrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
