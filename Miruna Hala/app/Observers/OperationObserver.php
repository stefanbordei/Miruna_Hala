<?php

namespace App\Observers;

use App\Models\Operation;
use App\Models\OrderActivity;

class OperationObserver
{
    public function updating(Operation $operation): void
    {
        if ($operation->isDirty('status')) {
            $old = $operation->getOriginal('status');
            $new = $operation->getAttribute('status');
            $oldLabel = Operation::STATUSES[$old] ?? $old;
            $newLabel = Operation::STATUSES[$new] ?? $new;

            OrderActivity::create([
                'order_id' => $operation->order_id,
                'user_id' => auth()->id(),
                'type' => 'operation_update',
                'description' => "Operație \"{$operation->name}\": $oldLabel → $newLabel",
                'changes' => ['operation_id' => $operation->id, 'status' => ['old' => $old, 'new' => $new]],
            ]);
        }
    }

    public function updated(Operation $operation): void
    {
        // When an operation is completed, unblock dependents
        if ($operation->wasChanged('status') && $operation->status === 'done') {
            foreach ($operation->dependents as $dependent) {
                $dependent->resolveBlockedStatus();
                $dependent->save();
            }

            // Try to advance the machine queue
            if ($operation->machine) {
                $operation->machine->advanceQueue();
            }
        }
    }
}
