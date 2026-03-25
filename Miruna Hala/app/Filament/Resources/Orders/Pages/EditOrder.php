<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Services\OrderService;
use Filament\Actions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('delay')
                ->label('Amânare Comandă')
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->form([
                    DatePicker::make('new_deadline')
                        ->label('Termen Nou')
                        ->required(),
                    Textarea::make('reason')
                        ->label('Motiv Amânare')
                        ->required(),
                ])
                ->action(function (array $data) {
                    app(OrderService::class)->delayOrder(
                        $this->record,
                        $data['new_deadline'],
                        $data['reason']
                    );
                    $this->refreshFormData(['deadline', 'original_deadline']);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
