<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Workers table
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization'); // welder, cnc_operator, lathe_operator, milling, unqualified
            $table->string('phone')->nullable();
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Machines table
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // lathe, plasma_cnc, guillotine, abkant, welding_station, roll, cutter, polisher, grinder, cnc_cutter
            $table->string('location')->nullable(); // where in the shop
            $table->enum('status', ['available', 'in_use', 'maintenance', 'offline'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Materials inventory
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // descriptive name
            $table->string('type'); // steel, stainless_steel, aluminum, corten, hardox
            $table->string('grade')->nullable(); // e.g. Hardox 450, AISI 304, S235
            $table->decimal('thickness', 8, 2)->nullable(); // mm
            $table->decimal('width', 10, 2)->nullable(); // mm
            $table->decimal('length', 10, 2)->nullable(); // mm
            $table->string('form')->default('sheet'); // sheet, bar, tube, plate, profile
            $table->decimal('quantity', 10, 2)->default(0); // units or kg
            $table->string('unit')->default('buc'); // buc, kg, m
            $table->decimal('price_per_unit', 10, 2)->nullable();
            $table->integer('min_stock')->default(0); // alert threshold
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Orders table
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('client_name');
            $table->string('client_phone')->nullable();
            $table->string('client_email')->nullable();
            $table->text('description');
            $table->enum('status', ['draft', 'waiting', 'in_progress', 'qc_check', 'done', 'shipped', 'cancelled'])->default('draft');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->date('deadline')->nullable();
            $table->decimal('estimated_hours', 8, 2)->nullable();
            $table->decimal('quoted_price', 12, 2)->nullable();
            $table->decimal('final_price', 12, 2)->nullable();
            $table->foreignId('assigned_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Order file attachments (drawings, PDFs)
        Schema::create('order_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type')->nullable(); // drawing, photo, document
            $table->timestamps();
        });

        // Operations (tasks within an order)
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // descriptive task name
            $table->string('operation_type'); // cut, bend, weld, turn, mill, polish, grind, assemble, paint
            $table->foreignId('worker_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('machine_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('sort_order')->default(0); // sequence within order
            $table->enum('status', ['waiting', 'ready', 'in_progress', 'paused', 'done', 'rejected'])->default('waiting');
            $table->decimal('estimated_hours', 8, 2)->nullable();
            $table->decimal('actual_hours', 8, 2)->nullable();
            $table->text('notes')->nullable();
            $table->text('worker_notes')->nullable(); // notes from the worker
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Time logs (worker start/stop tracking)
        Schema::create('time_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('worker_id')->constrained()->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Material usage per order (tracks what was consumed)
        Schema::create('material_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity_reserved', 10, 2)->default(0);
            $table->decimal('quantity_used', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_usage');
        Schema::dropIfExists('time_logs');
        Schema::dropIfExists('operations');
        Schema::dropIfExists('order_attachments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('machines');
        Schema::dropIfExists('workers');
    }
};
