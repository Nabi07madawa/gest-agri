<?php

namespace App\Filament\Resources\ProducteurResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ParcellesRelationManager extends RelationManager
{
    protected static string $relationship = 'parcelles';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('code')->required()->unique(ignoreRecord: true)->maxLength(255),
                Forms\Components\TextInput::make('superficie')->required()->numeric()->suffix('ha'),
                Forms\Components\TextInput::make('localisation')->maxLength(255),
                Forms\Components\TextInput::make('culture')->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable(),
                Tables\Columns\TextColumn::make('superficie')->suffix(' ha')->sortable(),
                Tables\Columns\TextColumn::make('localisation'),
                Tables\Columns\TextColumn::make('culture'),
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
