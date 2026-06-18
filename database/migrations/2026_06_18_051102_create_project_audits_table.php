<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_audits', function (Blueprint $table) {
            $table->id();
            $table->string('audit_number')->unique();
            $table->foreignId('assembly_work_order_id')->nullable()->constrained('assembly_work_orders')->nullOnDelete();
            $table->foreignId('auditor_id')->constrained('users')->cascadeOnDelete();
            $table->date('audit_date');
            $table->string('status')->default('draft'); // draft, completed

            // 1. Pemeriksaan Dokumen & Administrasi
            $table->boolean('doc_legalitas')->default(false);
            $table->boolean('doc_rab')->default(false);
            $table->boolean('doc_time_schedule')->default(false);
            $table->boolean('doc_kontrak')->default(false);
            $table->text('notes_admin')->nullable();

            // 2. Audit Keuangan & Penagihan
            $table->decimal('financial_progress_physical', 5, 2)->default(0);
            $table->decimal('financial_billing_invoice', 15, 2)->default(0);
            $table->boolean('financial_markup_check')->default(false);
            $table->decimal('financial_cost_overrun', 15, 2)->default(0);
            $table->text('notes_financial')->nullable();

            // 3. Evaluasi Progres Fisik & Kualitas (Quality Control)
            $table->decimal('qc_progress_target', 5, 2)->default(0);
            $table->decimal('qc_progress_actual', 5, 2)->default(0);
            $table->string('qc_material_quality')->default('good'); // good, fair, poor
            $table->boolean('qc_spec_conformity')->default(false);
            $table->text('notes_quality')->nullable();

            // 4. Audit Keselamatan Kerja (K3)
            $table->boolean('k3_compliance')->default(false);
            $table->boolean('k3_ppe_used')->default(false);
            $table->boolean('k3_risk_mitigated')->default(false);
            $table->text('notes_k3')->nullable();

            // 5. Kesesuaian Waktu & Sumber Daya
            $table->integer('resource_worker_count')->default(0);
            $table->string('resource_heavy_equipment')->nullable();
            $table->integer('resource_duration_days')->default(0);
            $table->text('notes_resources')->nullable();

            // Rekomendasi Umum
            $table->text('general_recommendation')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_audits');
    }
};
