<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Models\OrderActivity;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Istoric Activitate';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

                BadgeColumn::make('type')
                    ->label('Tip')
                    ->formatStateUsing(fn (string $state) => OrderActivity::TYPES[$state] ?? $state),

                TextColumn::make('description')
                    ->label('Descriere')
                    ->wrap(),

                TextColumn::make('user.name')
                    ->label('Utilizator'),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([])
            ->bulkActions([]);
    }
}
