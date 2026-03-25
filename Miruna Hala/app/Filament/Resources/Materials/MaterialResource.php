<?php

namespace App\Filament\Resources\Materials;

use App\Models\Material;
use BackedEnum;
use UnitEnum;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MaterialResource extends Resource
{
    protected static ?string $model = Material::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Materiale';

    protected static ?string $modelLabel = 'Material';

    protected static ?string $pluralModelLabel = 'Materiale';

    protected static string|UnitEnum|null $navigationGroup = 'Stocuri';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificare Material')
                    ->schema([
                        TextInput::make('name')
                            ->label('Denumire')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->label('Tip Metal')
                            ->options(Material::TYPES)
                            ->required(),

                        TextInput::make('grade')
                            ->label('Grad / Calitate')
                            ->placeholder('ex: S235, AISI 304, Hardox 450'),

                        Select::make('form')
                            ->label('Formă')
                            ->options(Material::FORMS)
                            ->default('sheet')
                            ->required(),
                    ])->columns(4),

                Section::make('Dimensiuni')
                    ->schema([
                        TextInput::make('thickness')
                            ->label('Grosime')
                            ->numeric()
                            ->suffix('mm'),

                        TextInput::make('width')
                            ->label('Lățime')
                            ->numeric()
                            ->suffix('mm'),

                        TextInput::make('length')
                            ->label('Lungime')
                            ->numeric()
                            ->suffix('mm'),
                    ])->columns(3),

                Section::make('Stoc & Preț')
                    ->schema([
                        TextInput::make('quantity')
                            ->label('Cantitate')
                            ->numeric()
                            ->required()
                            ->default(0),

                        Select::make('unit')
                            ->label('Unitate')
                            ->options([
                                'buc' => 'Bucăți',
                                'kg' => 'Kilograme',
                                'm' => 'Metri',
                            ])
                            ->default('buc')
                            ->required(),

                        TextInput::make('price_per_unit')
                            ->label('Preț / Unitate')
                            ->numeric()
                            ->prefix('RON'),

                        TextInput::make('min_stock')
                            ->label('Stoc Minim Alert')
                            ->numeric()
                            ->default(0)
                            ->helperText('Alertă când stocul scade sub această valoare'),
                    ])->columns(4),

                Textarea::make('notes')
                    ->label('Notițe')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Denumire')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Tip')
                    ->formatStateUsing(fn (string $state) => Material::TYPES[$state] ?? $state)
                    ->sortable(),

                TextColumn::make('grade')
                    ->label('Grad'),

                TextColumn::make('form')
                    ->label('Formă')
                    ->formatStateUsing(fn (string $state) => Material::FORMS[$state] ?? $state),

                TextColumn::make('thickness')
                    ->label('Grosime')
                    ->suffix(' mm')
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('Stoc')
                    ->sortable()
                    ->color(fn (Material $record) => $record->isLowStock() ? 'danger' : null)
                    ->weight(fn (Material $record) => $record->isLowStock() ? 'bold' : null),

                TextColumn::make('unit')
                    ->label('UM'),

                TextColumn::make('price_per_unit')
                    ->label('Preț/UM')
                    ->money('RON'),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tip Metal')
                    ->options(Material::TYPES),

                SelectFilter::make('form')
                    ->label('Formă')
                    ->options(Material::FORMS),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMaterials::route('/'),
            'create' => Pages\CreateMaterial::route('/create'),
            'edit' => Pages\EditMaterial::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $lowStock = static::getModel()::whereColumn('quantity', '<=', 'min_stock')
            ->where('min_stock', '>', 0)
            ->count();
        return $lowStock ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}
