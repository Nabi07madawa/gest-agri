<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParcelleResource\Pages;
use App\Models\Parcelle;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class ParcelleResource extends Resource
{
    protected static ?string $model = Parcelle::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-map';

    protected static UnitEnum|string|null $navigationGroup = 'Exploitation';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('superficie')
                    ->required()
                    ->numeric()
                    ->suffix('ha'),
                Forms\Components\TextInput::make('localisation')
                    ->maxLength(255),
                Forms\Components\TextInput::make('culture')
                    ->maxLength(255),
                Forms\Components\Select::make('producteur_id')
                    ->relationship('producteur', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('superficie')
                    ->suffix(' ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('localisation')
                    ->searchable(),
                Tables\Columns\TextColumn::make('culture'),
                Tables\Columns\TextColumn::make('producteur.nom')
                    ->label('Producteur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('culture')
                    ->options(fn () => \App\Models\Parcelle::distinct()->whereNotNull('culture')->pluck('culture', 'culture')->toArray()),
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

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\ParcelleResource\RelationManagers\ProductionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParcelles::route('/'),
            'create' => Pages\CreateParcelle::route('/create'),
            'edit' => Pages\EditParcelle::route('/{record}/edit'),
        ];
    }
}
