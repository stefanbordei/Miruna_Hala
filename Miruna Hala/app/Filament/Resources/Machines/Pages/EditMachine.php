<?php

namespace App\Filament\Resources\Machines\Pages;

use App\Filament\Resources\Machines\MachineResource;
use App\Models\Worker;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\EditRecord;

class EditMachine extends EditRecord
{
    protected static string $resource = MachineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('assignWorker')
                ->label('Schimbă Operator')
                ->icon('heroicon-o-user')
                ->color('info')
                ->form([
                    Select::make('worker_id')
                        ->label('Operator Nou')
                        ->options(Worker::where('active', true)->pluck('name', 'id'))
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data) {
                    $worker = Worker::find($data['worker_id']);
                    $this->record->assignWorker($worker);
                    $this->refreshFormData([]);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
