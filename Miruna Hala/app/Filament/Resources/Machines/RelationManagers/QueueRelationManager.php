<?php

namespace App\Filament\Resources\Machines\RelationManagers;

use App\Models\Operation;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QueueRelationManager extends RelationManager
{
    protected static string $relationship = 'queue';

    protected static ?string $title = 'Coadă Operații';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('queue_position')
                    ->label('#')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Operație')
                    ->weight('bold'),

                TextColumn::make('order.order_number')
                    ->label('Comandă')
                    ->badge(),

                TextColumn::make('order.client.company_name')
                    ->label('Client')
                    ->default('—'),

                TextColumn::make('operation_type')
                    ->label('Tip')
                    ->formatStateUsing(fn (string $state) => Operation::TYPES[$state] ?? $state),

                TextColumn::make('estimated_hours')
                    ->label('Ore Est.')
                    ->suffix('h'),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Operation::STATUSES[$state] ?? $state)
                    ->colors([
                        'gray' => 'waiting',
                        'warning' => 'ready',
                        'info' => 'in_progress',
                        'danger' => 'rejected',
                    ]),

                IconColumn::make('is_blocked')
                    ->label('Blocat')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-lock-open')
                    ->trueColor('danger')
                    ->falseColor('success'),

                TextColumn::make('blocked_reason')
                    ->label('Motiv Blocare')
                    ->limit(30)
                    ->default('—'),

                TextColumn::make('scheduled_start_at')
                    ->label('Start Estimat')
                    ->dateTime('d.m H:i')
                    ->default('—'),
            ])
            ->defaultSort('queue_position')
            ->reorderable('queue_position')
            ->actions([])
            ->bulkActions([]);
    }
}
