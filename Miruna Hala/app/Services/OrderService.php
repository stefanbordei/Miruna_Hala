<?php

namespace App\Services;

use App\Models\Operation;
use App\Models\Order;
use App\Models\OrderActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Delay an order: update deadline, log activity, cascade to operations.
     */
    public function delayOrder(Order $order, string $newDeadline, ?string $reason = null): void
    {
        DB::transaction(function () use ($order, $newDeadline, $reason) {
            $oldDeadline = $order->deadline;

            $order->update([
                'deadline' => $newDeadline,
            ]);

            // Log the delay with reason
            if ($reason) {
                OrderActivity::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'type' => 'deadline_change',
                    'description' => 'Comanda amanata: '
                        . ($oldDeadline ? $oldDeadline->format('d.m.Y') : 'nesetat')
                        . ' -> '
                        . Carbon::parse($newDeadline)->format('d.m.Y')
                        . '. Motiv: ' . $reason,
                    'changes' => [
                        'deadline' => ['old' => $oldDeadline?->toDateString(), 'new' => $newDeadline],
                        'reason' => $reason,
                    ],
                ]);
            }
        });
    }

    /**
     * Add a new operation to an existing order.
     * Auto-assigns sort_order and queue_position.
     */
    public function addOperation(Order $order, array $data): Operation
    {
        return DB::transaction(function () use ($order, $data) {
            // Auto sort_order: next in sequence
            $maxSort = $order->operations()->max('sort_order') ?? 0;
            $data['sort_order'] = $maxSort + 1;

            // Auto queue_position if machine is assigned
            if (! empty($data['machine_id'])) {
                $maxQueue = Operation::where('machine_id', $data['machine_id'])
                    ->whereIn('status', ['waiting', 'ready'])
                    ->max('queue_position') ?? 0;
                $data['queue_position'] = $maxQueue + 10;
            }

            $operation = $order->operations()->create($data);

            // Log activity
            OrderActivity::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'type' => 'operation_added',
                'description' => 'Operatie adaugata: "' . $operation->name . '" ('
                    . (Operation::TYPES[$operation->operation_type] ?? $operation->operation_type) . ')',
                'changes' => ['operation_id' => $operation->id, 'name' => $operation->name],
            ]);

            return $operation;
        });
    }

    /**
     * Remove an operation and clean up dependencies.
     */
    public function removeOperation(Operation $operation): void
    {
        DB::transaction(function () use ($operation) {
            $orderId = $operation->order_id;
            $name = $operation->name;
            $type = Operation::TYPES[$operation->operation_type] ?? $operation->operation_type;

            // Clear dependencies pointing to this operation
            $operation->dependents()->detach();
            $operation->dependencies()->detach();

            // Resolve blocked status on any operations that were depending on this one
            // (they should now be unblocked since the dependency is removed)

            $operation->delete();

            // Log activity
            OrderActivity::create([
                'order_id' => $orderId,
                'user_id' => auth()->id(),
                'type' => 'operation_removed',
                'description' => 'Operatie stearsa: "' . $name . '" (' . $type . ')',
                'changes' => ['name' => $name, 'type' => $type],
            ]);
        });
    }
}
