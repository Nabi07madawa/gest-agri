<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProducteurResource\Pages;
use App\Models\Producteur;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class ProducteurResource extends Resource
{
    protected static ?string $model = Producteur::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static UnitEnum|string|null $navigationGroup = 'Exploitation';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations personnelles')
                    ->schema([
                        Forms\Components\FileUpload::make('photo')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('producteurs')
                            ->visibility('public')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('nom')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('prenom')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('genre')
                            ->options([
                                'Homme' => 'Homme',
                                'Femme' => 'Femme',
                            ]),
                        Forms\Components\DatePicker::make('date_naissance')
                            ->label('Date de naissance'),
                        Forms\Components\TextInput::make('numero_cni')
                            ->label('N° CNI')
                            ->maxLength(255),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'Actif' => 'Actif',
                                'Inactif' => 'Inactif',
                            ])
                            ->default('Actif')
                            ->required(),
                    ])->columns(2),

                Section::make('Contact & Localisation')
                    ->schema([
                        Forms\Components\TextInput::make('telephone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('adresse')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('latitude')
                            ->maxLength(255)
                            ->placeholder('5.3364'),
                        Forms\Components\TextInput::make('longitude')
                            ->maxLength(255)
                            ->placeholder('-4.0266'),
                    ])->columns(2),

                Section::make('Organisation')
                    ->schema([
                        Forms\Components\Select::make('cooperative_id')
                            ->relationship('cooperative', 'nom')
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->circular()
                    ->defaultImageUrl(fn () => 'https://ui-avatars.com/api/?name=P&background=009A44&color=fff'),
                Tables\Columns\TextColumn::make('nom')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('prenom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('genre')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Homme' => 'info',
                        'Femme' => 'pink',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('telephone'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Actif' => 'success',
                        'Inactif' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('cooperative.nom')
                    ->label('Coopérative'),
                Tables\Columns\TextColumn::make('parcelles_count')
                    ->counts('parcelles')
                    ->label('Parcelles'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('cooperative_id')
                    ->relationship('cooperative', 'nom')
                    ->label('Coopérative')
                    ->preload(),
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'Actif' => 'Actif',
                        'Inactif' => 'Inactif',
                    ]),
                Tables\Filters\SelectFilter::make('genre')
                    ->options([
                        'Homme' => 'Homme',
                        'Femme' => 'Femme',
                    ]),
            ])
            ->actions([
                Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn ($record) => route('pdf.fiche-producteur', $record), shouldOpenInNewTab: true),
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
            \App\Filament\Resources\ProducteurResource\RelationManagers\ParcellesRelationManager::class,
            \App\Filament\Resources\ProducteurResource\RelationManagers\DistributionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducteurs::route('/'),
            'create' => Pages\CreateProducteur::route('/create'),
            'edit' => Pages\EditProducteur::route('/{record}/edit'),
        ];
    }
}
