<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderActivity;

class OrderObserver
{
    public function updating(Order $order): void
    {
        $tracked = ['status', 'priority', 'deadline', 'client_id', 'assigned_manager_id'];

        foreach ($tracked as $field) {
            if ($order->isDirty($field)) {
                $old = $order->getOriginal($field);
                $new = $order->getAttribute($field);

                // Build Romanian description
                $descriptions = [
                    'status' => 'Status schimbat',
                    'priority' => 'Prioritate schimbată',
                    'deadline' => 'Termen schimbat',
                    'client_id' => 'Client schimbat',
                    'assigned_manager_id' => 'Manager schimbat',
                ];

                $desc = $descriptions[$field] ?? "Câmp $field modificat";

                // For status and priority, use Romanian labels
                if ($field === 'status') {
                    $oldLabel = Order::STATUSES[$old] ?? $old;
                    $newLabel = Order::STATUSES[$new] ?? $new;
                    $desc = "Status schimbat: $oldLabel → $newLabel";
                } elseif ($field === 'priority') {
                    $oldLabel = Order::PRIORITIES[$old] ?? $old;
                    $newLabel = Order::PRIORITIES[$new] ?? $new;
                    $desc = "Prioritate schimbată: $oldLabel → $newLabel";
                } elseif ($field === 'deadline') {
                    $oldDate = $old ? \Carbon\Carbon::parse($old)->format('d.m.Y') : 'nesetat';
                    $newDate = $new ? \Carbon\Carbon::parse($new)->format('d.m.Y') : 'nesetat';
                    $desc = "Termen schimbat: $oldDate → $newDate";
                }

                OrderActivity::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'type' => $field . '_change',
                    'description' => $desc,
                    'changes' => [$field => ['old' => $old, 'new' => $new]],
                ]);
            }
        }

        // Set original_deadline on first deadline change
        if ($order->isDirty('deadline') && is_null($order->original_deadline)) {
            $order->original_deadline = $order->getOriginal('deadline');
        }
    }
}
