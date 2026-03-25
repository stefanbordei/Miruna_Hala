<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\Operation;
use App\Models\Worker;
use Illuminate\Support\Facades\DB;

class MachineScheduleService
{
    /**
     * Reorder the queue of operations on a machine.
     * Receives an ordered array of operation IDs after drag-drop.
     * Uses gap numbering (10, 20, 30...) for easy future inserts.
     * The in_progress operation is excluded from reordering.
     */
    public function reorderQueue(Machine $machine, array $operationIds): void
    {
        DB::transaction(function () use ($machine, $operationIds) {
            $position = 10;
            foreach ($operationIds as $operationId) {
                Operation::where('id', $operationId)
                    ->where('machine_id', $machine->id)
                    ->whereIn('status', ['waiting', 'ready'])
                    ->update(['queue_position' => $position]);
                $position += 10;
            }
            $machine->recalculateSchedule();
        });
    }

    /**
     * Move an operation to a different machine, optionally at a specific queue position.
     * Removes from old machine queue and adds to new one.
     */
    public function moveOperationToMachine(Operation $operation, Machine $targetMachine, ?int $position = null): void
    {
        DB::transaction(function () use ($operation, $targetMachine, $position) {
            $oldMachine = $operation->machine;

            // If no position specified, add to end of queue
            if ($position === null) {
                $maxPos = Operation::where('machine_id', $targetMachine->id)
                    ->whereIn('status', ['waiting', 'ready'])
                    ->max('queue_position') ?? 0;
                $position = $maxPos + 10;
            }

            $operation->update([
                'machine_id' => $targetMachine->id,
                'queue_position' => $position,
            ]);

            // Recalculate both machines
            if ($oldMachine) {
                $oldMachine->recalculateSchedule();
            }
            $targetMachine->recalculateSchedule();
        });
    }

    /**
     * Complete an operation: mark done, unblock dependents, advance machine queue.
     */
    public function completeOperation(Operation $operation): void
    {
        DB::transaction(function () use ($operation) {
            $operation->update([
                'status' => 'done',
                'completed_at' => now(),
            ]);

            // The OperationObserver handles unblocking dependents and advancing queue
        });
    }

    /**
     * Reassign a worker to a machine.
     * Closes the current assignment and creates a new one.
     */
    public function reassignWorker(Machine $machine, Worker $worker): void
    {
        DB::transaction(function () use ($machine, $worker) {
            $machine->assignWorker($worker);
        });
    }

    /**
     * Auto-assign queue positions to all unpositioned operations on a machine.
     */
    public function autoAssignQueuePositions(Machine $machine): void
    {
        $unpositioned = Operation::where('machine_id', $machine->id)
            ->whereIn('status', ['waiting', 'ready'])
            ->whereNull('queue_position')
            ->orderBy('created_at')
            ->get();

        $maxPos = Operation::where('machine_id', $machine->id)
            ->whereIn('status', ['waiting', 'ready'])
            ->whereNotNull('queue_position')
            ->max('queue_position') ?? 0;

        foreach ($unpositioned as $op) {
            $maxPos += 10;
            $op->update(['queue_position' => $maxPos]);
        }
    }
}
