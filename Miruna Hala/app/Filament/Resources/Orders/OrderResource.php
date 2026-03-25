<?php

namespace App\Filament\Resources\Orders;

use App\Models\Order;
use App\Models\Operation;
use App\Models\Worker;
use App\Models\Machine;
use App\Models\Material;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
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

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Comenzi';

    protected static ?string $modelLabel = 'Comandă';

    protected static ?string $pluralModelLabel = 'Comenzi';

    protected static string|UnitEnum|null $navigationGroup = 'Producție';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalii Comandă')
                    ->columns(6)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Număr Comandă')
                            ->default(fn () => Order::generateOrderNumber())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('client_id')
                            ->label('Client')
                            ->relationship('client', 'company_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options(Order::STATUSES)
                            ->default('draft')
                            ->required(),

                        Select::make('priority')
                            ->label('Prioritate')
                            ->options(Order::PRIORITIES)
                            ->default('normal')
                            ->required(),

                        DatePicker::make('deadline')
                            ->label('Termen Livrare'),

                        TextInput::make('original_deadline')
                            ->label('Termen Inițial')
                            ->disabled()
                            ->visible(fn ($record) => $record && $record->original_deadline && $record->original_deadline != $record->deadline),
                    ]),

                Section::make('Descriere & Prețuri')
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('description')
                            ->label('Descriere Lucrare')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('estimated_hours')
                            ->label('Ore Estimate')
                            ->numeric()
                            ->suffix('ore'),

                        TextInput::make('quoted_price')
                            ->label('Preț Ofertă')
                            ->numeric()
                            ->prefix('RON'),

                        TextInput::make('final_price')
                            ->label('Preț Final')
                            ->numeric()
                            ->prefix('RON'),

                        Select::make('assigned_manager_id')
                            ->label('Manager Responsabil')
                            ->relationship('assignedManager', 'name')
                            ->searchable()
                            ->preload(),
                    ]),

                Section::make('Operațiuni')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('operations')
                            ->relationship()
                            ->label('')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Denumire')
                                    ->required(),

                                Select::make('operation_type')
                                    ->label('Tip')
                                    ->options(Operation::TYPES)
                                    ->required(),

                                Select::make('worker_id')
                                    ->label('Muncitor')
                                    ->options(fn () => Worker::where('active', true)->pluck('name', 'id'))
                                    ->searchable(),

                                Select::make('machine_id')
                                    ->label('Mașină')
                                    ->options(fn () => Machine::where('status', '!=', 'offline')->pluck('name', 'id'))
                                    ->searchable(),

                                TextInput::make('estimated_hours')
                                    ->label('Ore Est.')
                                    ->numeric(),

                                Select::make('status')
                                    ->label('Status')
                                    ->options(Operation::STATUSES)
                                    ->default('waiting'),

                                Textarea::make('notes')
                                    ->label('Notițe')
                                    ->rows(1),
                            ])
                            ->columns(7)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string =>
                                ($state['name'] ?? '') . ' — ' . (Operation::TYPES[$state['operation_type'] ?? ''] ?? '')
                            ),
                    ]),

                Section::make('Materiale Necesare')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('materialUsages')
                            ->relationship()
                            ->label('')
                            ->schema([
                                Select::make('material_id')
                                    ->label('Material')
                                    ->options(fn () => Material::all()->pluck('full_description', 'id'))
                                    ->searchable()
                                    ->required(),

                                TextInput::make('quantity_reserved')
                                    ->label('Cantitate Rezervată')
                                    ->numeric()
                                    ->required(),

                                TextInput::make('quantity_used')
                                    ->label('Cantitate Folosită')
                                    ->numeric()
                                    ->default(0),

                                TextInput::make('notes')
                                    ->label('Notițe'),
                            ])
                            ->columns(4),
                    ]),

                Section::make('Fișiere Atașate')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('attachments')
                            ->relationship()
                            ->label('')
                            ->schema([
                                FileUpload::make('file_path')
                                    ->label('Fișier')
                                    ->disk('public')
                                    ->directory('order-attachments')
                                    ->visibility('public')
                                    ->openable()
                                    ->downloadable()
                                    ->previewable()
                                    ->required(),

                                TextInput::make('file_name')
                                    ->label('Denumire'),

                                Select::make('file_type')
                                    ->label('Tip')
                                    ->options([
                                        'drawing' => 'Desen Tehnic',
                                        'photo' => 'Fotografie',
                                        'document' => 'Document',
                                    ]),
                            ])
                            ->columns(3),
                    ]),

                Textarea::make('notes')
                    ->label('Notițe Generale')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Nr. Comandă')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('client.company_name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Order::STATUSES[$state] ?? $state)
                    ->colors([
                        'gray' => 'draft',
                        'warning' => 'waiting',
                        'info' => 'in_progress',
                        'primary' => 'qc_check',
                        'success' => fn ($state) => in_array($state, ['done', 'shipped']),
                        'danger' => 'cancelled',
                    ]),

                BadgeColumn::make('priority')
                    ->label('Prioritate')
                    ->formatStateUsing(fn (string $state) => Order::PRIORITIES[$state] ?? $state)
                    ->colors([
                        'gray' => 'low',
                        'info' => 'normal',
                        'warning' => 'high',
                        'danger' => 'urgent',
                    ]),

                TextColumn::make('deadline')
                    ->label('Termen')
                    ->date('d.m.Y')
                    ->sortable()
                    ->color(fn (Order $record) => $record->is_overdue ? 'danger' : null),

                TextColumn::make('progress')
                    ->label('Progres')
                    ->state(fn (Order $record) => $record->progress . '%'),

                TextColumn::make('operations_count')
                    ->counts('operations')
                    ->label('Op.')
                    ->sortable(),

                TextColumn::make('quoted_price')
                    ->label('Preț')
                    ->money('RON')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Creat')
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Order::STATUSES),

                SelectFilter::make('priority')
                    ->label('Prioritate')
                    ->options(Order::PRIORITIES),
            ])
            ->actions([
                EditAction::make(),
                ViewAction::make(),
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
            RelationManagers\ActivitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereIn('status', ['in_progress', 'waiting'])->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
