<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_components', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('type'); // earning or deduction
            $table->string('behavior')->default('fixed'); // fixed or variable
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('salary_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('salary_template_components', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('salary_template_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('payroll_component_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('umk_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('branch_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->year('year');
            $table->timestamps();

            $table->unique(['branch_id', 'year']);
        });

        Schema::create('tax_rates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->decimal('min_salary', 15, 2);
            $table->decimal('max_salary', 15, 2)->nullable();
            $table->decimal('rate', 5, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_rates');
        Schema::dropIfExists('umk_settings');
        Schema::dropIfExists('salary_template_components');
        Schema::dropIfExists('salary_templates');
        Schema::dropIfExists('payroll_components');
    }
};