<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->decimal('base_salary', 12, 2)->default(0)->after('employee_id');
            $table->decimal('deductions', 12, 2)->default(0)->after('base_salary');
            $table->unsignedTinyInteger('absences_count')->default(0)->after('deductions');
            $table->decimal('overtime_hours', 5, 2)->default(0)->after('absences_count');
            $table->decimal('overtime_amount', 12, 2)->default(0)->after('overtime_hours');
            $table->decimal('manual_adjustment', 12, 2)->default(0)->after('overtime_amount');
            $table->string('adjustment_note')->nullable()->after('manual_adjustment');
            $table->string('pdf_path')->nullable()->after('net_pay');
            $table->timestamp('generated_at')->nullable()->after('pdf_path');
        });
    }

    public function down(): void
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->dropColumn([
                'base_salary', 'deductions', 'absences_count', 
                'overtime_hours', 'overtime_amount', 'manual_adjustment', 
                'adjustment_note', 'pdf_path', 'generated_at'
            ]);
        });
    }
};
