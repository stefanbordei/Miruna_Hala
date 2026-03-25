<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('setReminder')
                ->label('Setează Reminder Plată')
                ->icon('heroicon-o-bell-alert')
                ->color('warning')
                ->form([
                    Select::make('reminder_period')
                        ->label('Când să te amintesc')
                        ->options([
                            '5_days' => 'În 5 zile lucrătoare',
                            '7_days' => 'Într-o săptămână',
                            '10_days' => 'În 10 zile lucrătoare',
                            '14_days' => 'În 2 săptămâni',
                        ])
                        ->required(),
                ])
                ->action(function (array $data) {
                    $days = match($data['reminder_period']) {
                        '5_days' => 7,
                        '7_days' => 7,
                        '10_days' => 14,
                        '14_days' => 14,
                    };

                    $this->record->update([
                        'payment_reminder_date' => now()->addDays($days),
                    ]);

                    $this->refreshFormData(['payment_reminder_date']);

                    \Filament\Notifications\Notification::make()
                        ->title('Reminder setat!')
                        ->body('Vei fi notificat pe ' . now()->addDays($days)->format('d.m.Y') . ' să suni clientul pentru plată.')
                        ->success()
                        ->send();
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
