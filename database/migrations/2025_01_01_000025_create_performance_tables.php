<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('period_month');
            $table->year('period_year');
            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('grade', 5)->nullable();
            $table->string('status', 20)->default('draft');
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'period_month', 'period_year']);
        });

        Schema::create('kpi_indicators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kpi_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('target', 10, 2);
            $table->decimal('actual', 10, 2)->nullable();
            $table->decimal('weight', 5, 2);
            $table->decimal('score', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('reviewer_id')->constrained('employees')->cascadeOnDelete();
            $table->string('review_period', 20);
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->string('overall_grade', 5)->nullable();
            $table->text('strengths')->nullable();
            $table->text('improvements')->nullable();
            $table->text('comments')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamps();
        });

        Schema::create('performance_review_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('performance_review_id')->constrained()->cascadeOnDelete();
            $table->string('criteria');
            $table->decimal('weight', 5, 2);
            $table->decimal('score', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_review_details');
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('kpi_indicators');
        Schema::dropIfExists('kpis');
    }
};