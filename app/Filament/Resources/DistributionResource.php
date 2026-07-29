<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DistributionResource\Pages;
use App\Models\Distribution;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class DistributionResource extends Resource
{
    protected static ?string $model = Distribution::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-truck';

    protected static UnitEnum|string|null $navigationGroup = 'Exploitation';

    protected static ?string $navigationLabel = 'Distributions';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('intrant_id')
                    ->relationship('intrant', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('producteur_id')
                    ->relationship('producteur', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('quantite')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('campagne')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('2024/2025'),
                Forms\Components\DatePicker::make('date_distribution')
                    ->required()
                    ->default(now()),
                Forms\Components\Textarea::make('observations')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('intrant.nom')
                    ->label('Intrant')
                    ->searchable(),
                Tables\Columns\TextColumn::make('producteur.nom')
                    ->label('Producteur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantite')
                    ->sortable(),
                Tables\Columns\TextColumn::make('campagne')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_distribution')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('campagne')
                    ->options(fn () => Distribution::distinct()->pluck('campagne', 'campagne')->toArray()),
                Tables\Filters\SelectFilter::make('intrant_id')
                    ->relationship('intrant', 'nom')
                    ->label('Intrant'),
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
            'index' => Pages\ListDistributions::route('/'),
            'create' => Pages\CreateDistribution::route('/create'),
            'edit' => Pages\EditDistribution::route('/{record}/edit'),
        ];
    }
}
