<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductionResource\Pages;
use App\Models\Production;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class ProductionResource extends Resource
{
    protected static ?string $model = Production::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static UnitEnum|string|null $navigationGroup = 'Exploitation';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('parcelle_id')
                    ->relationship('parcelle', 'code')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('campagne')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('2024/2025'),
                Forms\Components\TextInput::make('quantite')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('unite')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('kg, tonnes...'),
                Forms\Components\DatePicker::make('date_recolte'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('parcelle.code')
                    ->label('Parcelle')
                    ->searchable(),
                Tables\Columns\TextColumn::make('campagne')
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantite')
                    ->sortable(),
                Tables\Columns\TextColumn::make('unite'),
                Tables\Columns\TextColumn::make('date_recolte')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('campagne')
                    ->options(fn () => \App\Models\Production::distinct()->pluck('campagne', 'campagne')->toArray()),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductions::route('/'),
            'create' => Pages\CreateProduction::route('/create'),
            'edit' => Pages\EditProduction::route('/{record}/edit'),
        ];
    }
}
