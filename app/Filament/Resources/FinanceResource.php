<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinanceResource\Pages;
use App\Models\Finance;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class FinanceResource extends Resource
{
    protected static ?string $model = Finance::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';

    protected static UnitEnum|string|null $navigationGroup = 'Finance';

    protected static ?string $navigationLabel = 'Suivi Financier';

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
                Forms\Components\Select::make('type')
                    ->options([
                        'Dépense' => 'Dépense',
                        'Revenu' => 'Revenu',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('description')
                    ->maxLength(255)
                    ->placeholder('Achat engrais, Vente cacao...'),
                Forms\Components\TextInput::make('montant')
                    ->required()
                    ->numeric()
                    ->prefix('FCFA'),
                Forms\Components\DatePicker::make('date_operation')
                    ->required()
                    ->default(now()),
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
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Revenu' => 'success',
                        'Dépense' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('description')
                    ->limit(30),
                Tables\Columns\TextColumn::make('montant')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_operation')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Dépense' => 'Dépense',
                        'Revenu' => 'Revenu',
                    ]),
                Tables\Filters\SelectFilter::make('campagne')
                    ->options(fn () => Finance::distinct()->pluck('campagne', 'campagne')->toArray()),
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
            'index' => Pages\ListFinances::route('/'),
            'create' => Pages\CreateFinance::route('/create'),
            'edit' => Pages\EditFinance::route('/{record}/edit'),
        ];
    }
}
