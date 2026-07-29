<?php

namespace App\Filament\Resources\ParcelleResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ProductionsRelationManager extends RelationManager
{
    protected static string $relationship = 'productions';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('campagne')->required()->maxLength(255),
                Forms\Components\TextInput::make('quantite')->required()->numeric(),
                Forms\Components\TextInput::make('unite')->required()->maxLength(255),
                Forms\Components\DatePicker::make('date_recolte'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('campagne')->searchable(),
                Tables\Columns\TextColumn::make('quantite')->sortable(),
                Tables\Columns\TextColumn::make('unite'),
                Tables\Columns\TextColumn::make('date_recolte')->date()->sortable(),
            ])
            ->filters([])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
