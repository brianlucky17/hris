<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('department_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('position_id')->constrained()->cascadeOnDelete();
            $table->uuid('supervisor_id')->nullable();
            $table->string('employee_id_number', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('gender', 10);
            $table->date('date_of_birth');
            $table->string('place_of_birth', 100)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->string('nik_ktp', 20)->nullable();
            $table->string('npwp', 30)->nullable();
            $table->string('bpjs_kesehatan', 20)->nullable();
            $table->string('bpjs_ketenagakerjaan', 20)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('employment_status', 20)->default('permanent');
            $table->date('join_date');
            $table->date('end_date')->nullable();
            $table->date('resign_date')->nullable();
            $table->decimal('base_salary', 15, 2)->default(0);
            $table->string('ptkp_status', 10)->default('TK/0');
            $table->string('tax_method', 10)->default('gross');
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('supervisor_id')->references('id')->on('employees')->nullOnDelete();
            $table->index(['company_id', 'branch_id']);
            $table->index(['company_id', 'department_id']);
            $table->index(['company_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};