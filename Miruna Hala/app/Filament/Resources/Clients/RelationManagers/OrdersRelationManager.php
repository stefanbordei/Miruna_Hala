<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Models\Order;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'Comenzi Client';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Nr. Comanda')
                    ->weight('bold')
                    ->url(fn ($record) => route('filament.admin.resources.orders.edit', $record)),

                TextColumn::make('description')
                    ->label('Descriere')
                    ->limit(50),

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
                    ->color(fn (Order $record) => $record->is_overdue ? 'danger' : null),

                TextColumn::make('quoted_price')
                    ->label('Pret')
                    ->money('RON'),

                TextColumn::make('progress')
                    ->label('Progres')
                    ->state(fn (Order $record) => $record->progress . '%'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
