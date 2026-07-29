<?php

namespace App\Filament\Resources\IntrantResource\Pages;

use App\Filament\Resources\IntrantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIntrants extends ListRecords
{
    protected static string $resource = IntrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
