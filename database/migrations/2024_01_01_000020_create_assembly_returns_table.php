<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assembly_returns', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->unique();
            $table->foreignId('assembly_work_order_id')->constrained()->cascadeOnDelete();
            $table->date('return_date');
            $table->text('reason')->nullable();
            $table->enum('status', ['draft', 'approved', 'rejected', 'completed'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assembly_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assembly_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 15, 4);
            $table->string('unit');
            $table->string('condition')->default('good'); // good, damaged, expired
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assembly_return_items');
        Schema::dropIfExists('assembly_returns');
    }
};
