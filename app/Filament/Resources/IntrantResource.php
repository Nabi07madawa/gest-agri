<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IntrantResource\Pages;
use App\Models\Intrant;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class IntrantResource extends Resource
{
    protected static ?string $model = Intrant::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-beaker';

    protected static UnitEnum|string|null $navigationGroup = 'Exploitation';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('nom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('type')
                    ->options([
                        'Engrais' => 'Engrais',
                        'Pesticide' => 'Pesticide',
                        'Herbicide' => 'Herbicide',
                        'Semence' => 'Semence',
                        'Autre' => 'Autre',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('quantite')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('unite')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('kg, L, sac...'),
                Forms\Components\TextInput::make('prix_unitaire')
                    ->required()
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0),
                Forms\Components\Select::make('partenaire_id')
                    ->relationship('partenaire', 'nom')
                    ->searchable()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge(),
                Tables\Columns\TextColumn::make('quantite')
                    ->sortable(),
                Tables\Columns\TextColumn::make('unite'),
                Tables\Columns\TextColumn::make('prix_unitaire')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('partenaire.nom')
                    ->label('Fournisseur'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Engrais' => 'Engrais',
                        'Pesticide' => 'Pesticide',
                        'Herbicide' => 'Herbicide',
                        'Semence' => 'Semence',
                    ]),
                Tables\Filters\SelectFilter::make('partenaire_id')
                    ->relationship('partenaire', 'nom')
                    ->label('Fournisseur')
                    ->preload(),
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
            'index' => Pages\ListIntrants::route('/'),
            'create' => Pages\CreateIntrant::route('/create'),
            'edit' => Pages\EditIntrant::route('/{record}/edit'),
        ];
    }
}
