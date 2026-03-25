<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Models\Invoice;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class InvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'invoices';

    protected static ?string $title = 'Facturi Client';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('Nr. Factura')
                    ->weight('bold')
                    ->url(fn ($record) => route('filament.admin.resources.invoices.edit', $record)),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Invoice::STATUSES[$state] ?? $state)
                    ->colors(Invoice::STATUS_COLORS),

                TextColumn::make('issue_date')
                    ->label('Data Emiterii')
                    ->date('d.m.Y'),

                TextColumn::make('due_date')
                    ->label('Scadenta')
                    ->date('d.m.Y'),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('RON'),

                TextColumn::make('payment_method')
                    ->label('Plata')
                    ->formatStateUsing(fn (?string $state) => $state ? (Invoice::PAYMENT_METHODS[$state] ?? $state) : '-'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
