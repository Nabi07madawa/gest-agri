<?php

namespace App\Filament\Resources\ProducteurResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class DistributionsRelationManager extends RelationManager
{
    protected static string $relationship = 'distributions';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('intrant_id')
                    ->relationship('intrant', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('quantite')->required()->numeric(),
                Forms\Components\TextInput::make('campagne')->required()->maxLength(255),
                Forms\Components\DatePicker::make('date_distribution')->required(),
                Forms\Components\Textarea::make('observations'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('intrant.nom')->label('Intrant'),
                Tables\Columns\TextColumn::make('quantite')->sortable(),
                Tables\Columns\TextColumn::make('campagne'),
                Tables\Columns\TextColumn::make('date_distribution')->date()->sortable(),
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
