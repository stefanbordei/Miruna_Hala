<?php

namespace App\Filament\Resources\Workers;

use App\Models\Worker;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class WorkerResource extends Resource
{
    protected static ?string $model = Worker::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Muncitori';

    protected static ?string $modelLabel = 'Muncitor';

    protected static ?string $pluralModelLabel = 'Muncitori';

    protected static string|UnitEnum|null $navigationGroup = 'Producție';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nume Complet')
                    ->required()
                    ->maxLength(255),

                Select::make('specialization')
                    ->label('Specializare')
                    ->options(Worker::SPECIALIZATIONS)
                    ->required(),

                TextInput::make('phone')
                    ->label('Telefon')
                    ->tel(),

                Toggle::make('active')
                    ->label('Activ')
                    ->default(true),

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
                    ->label('Nume')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('specialization')
                    ->label('Specializare')
                    ->formatStateUsing(fn (string $state) => Worker::SPECIALIZATIONS[$state] ?? $state)
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('Telefon'),

                IconColumn::make('active')
                    ->label('Activ')
                    ->boolean(),

                TextColumn::make('active_operations_count')
                    ->counts('activeOperations')
                    ->label('Taskuri Active'),
            ])
            ->filters([
                SelectFilter::make('specialization')
                    ->label('Specializare')
                    ->options(Worker::SPECIALIZATIONS),

                TernaryFilter::make('active')
                    ->label('Activ'),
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
            'index' => Pages\ListWorkers::route('/'),
            'create' => Pages\CreateWorker::route('/create'),
            'edit' => Pages\EditWorker::route('/{record}/edit'),
        ];
    }
}
