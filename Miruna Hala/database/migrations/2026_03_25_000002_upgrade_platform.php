<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Clients table
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('cui')->unique()->nullable();
            $table->string('reg_com')->nullable();
            $table->text('address')->nullable();
            $table->text('delivery_address')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('iban')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // Invoices table
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['draft', 'issued', 'sent', 'paid', 'overdue', 'cancelled'])->default('draft');
            $table->date('issue_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('paid_date')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('vat_percent', 5, 2)->default(19);
            $table->decimal('vat_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('payment_method', ['transfer', 'cash', 'card'])->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['client_id', 'status']);
        });

        // Invoice items table
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->decimal('quantity', 10, 2)->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamps();
        });

        // Order activities table
        Schema::create('order_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->text('description');
            $table->json('changes')->nullable();
            $table->timestamps();
        });

        // Operation dependencies table
        Schema::create('operation_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('depends_on_id')->constrained('operations')->cascadeOnDelete();

            $table->unique(['operation_id', 'depends_on_id']);
        });

        // Machine assignments table
        Schema::create('machine_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('worker_id')->constrained()->cascadeOnDelete();
            $table->timestamp('assigned_at');
            $table->timestamp('unassigned_at')->nullable();
            $table->timestamps();
        });

        // Modify orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete()->after('description');
            $table->date('original_deadline')->nullable()->after('deadline');
        });

        // Modify operations table
        Schema::table('operations', function (Blueprint $table) {
            $table->integer('queue_position')->nullable()->after('sort_order');
            $table->timestamp('scheduled_start_at')->nullable()->after('completed_at');
            $table->timestamp('scheduled_end_at')->nullable()->after('scheduled_start_at');
            $table->boolean('is_blocked')->default(false)->after('status');
            $table->string('blocked_reason')->nullable()->after('is_blocked');

            $table->index(['machine_id', 'queue_position']);
        });
    }

    public function down(): void
    {
        // Revert operations table modifications
        Schema::table('operations', function (Blueprint $table) {
            $table->dropIndex(['machine_id', 'queue_position']);
            $table->dropColumn([
                'queue_position',
                'scheduled_start_at',
                'scheduled_end_at',
                'is_blocked',
                'blocked_reason',
            ]);
        });

        // Revert orders table modifications
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_id');
            $table->dropColumn('original_deadline');
        });

        Schema::dropIfExists('machine_assignments');
        Schema::dropIfExists('operation_dependencies');
        Schema::dropIfExists('order_activities');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('clients');
    }
};
