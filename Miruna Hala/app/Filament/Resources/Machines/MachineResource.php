<?php

namespace App\Filament\Resources\Machines;

use App\Models\Machine;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MachineResource extends Resource
{
    protected static ?string $model = Machine::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Utilaje';

    protected static ?string $modelLabel = 'Utilaj';

    protected static ?string $pluralModelLabel = 'Utilaje';

    protected static string|UnitEnum|null $navigationGroup = 'Producție';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Denumire')
                    ->required()
                    ->maxLength(255),

                Select::make('type')
                    ->label('Tip')
                    ->options(Machine::TYPES)
                    ->required(),

                TextInput::make('location')
                    ->label('Locație în Atelier'),

                Select::make('status')
                    ->label('Status')
                    ->options(Machine::STATUSES)
                    ->default('available')
                    ->required(),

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
                    ->formatStateUsing(fn (string $state) => Machine::TYPES[$state] ?? $state)
                    ->sortable(),

                TextColumn::make('location')
                    ->label('Locație'),

                TextColumn::make('currentAssignment.worker.name')
                    ->label('Operator Curent')
                    ->default('—')
                    ->badge()
                    ->color('info'),

                TextColumn::make('currentOperation.name')
                    ->label('Operație Curentă')
                    ->default('—')
                    ->limit(30),

                TextColumn::make('queue_count')
                    ->counts('queue')
                    ->label('În Coadă'),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Machine::STATUSES[$state] ?? $state)
                    ->colors([
                        'success' => 'available',
                        'info' => 'in_use',
                        'warning' => 'maintenance',
                        'danger' => 'offline',
                    ]),

                TextColumn::make('operations_count')
                    ->counts('operations')
                    ->label('Operații Active'),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tip')
                    ->options(Machine::TYPES),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Machine::STATUSES),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\QueueRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMachines::route('/'),
            'create' => Pages\CreateMachine::route('/create'),
            'edit' => Pages\EditMachine::route('/{record}/edit'),
            'view' => Pages\ViewMachine::route('/{record}'),
        ];
    }
}
