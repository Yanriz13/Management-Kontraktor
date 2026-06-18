<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assembly_work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->unique();
            $table->foreignId('bom_id')->constrained()->cascadeOnDelete();
            $table->decimal('planned_quantity', 15, 4);
            $table->decimal('actual_quantity', 15, 4)->default(0);
            $table->date('planned_date');
            $table->date('actual_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('qr_code')->nullable()->unique();
            $table->enum('status', ['draft', 'approved', 'in_progress', 'completed', 'rejected', 'cancelled'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assembly_work_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assembly_work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->decimal('planned_quantity', 15, 4);
            $table->decimal('actual_quantity', 15, 4)->default(0);
            $table->string('unit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assembly_work_order_items');
        Schema::dropIfExists('assembly_work_orders');
    }
};
