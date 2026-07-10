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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('employee_code');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone_number')->nullable();
            // CNIC is encrypted via cast. A true unique cross-tenant check requires a hashed column.
            $table->text('cnic_number')->nullable();
            $table->foreignId('department_id')->constrained('departments');
            $table->decimal('monthly_salary', 12, 2);
            $table->date('join_date');
            $table->enum('status', ['active', 'inactive', 'terminated'])->default('active');
            $table->timestamps();

            $table->unique(['company_id', 'employee_code']);
            $table->unique(['company_id', 'email']);
            // NOTE: This unique constraint applies to the encrypted ciphertext.
            $table->unique(['company_id', 'cnic_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
