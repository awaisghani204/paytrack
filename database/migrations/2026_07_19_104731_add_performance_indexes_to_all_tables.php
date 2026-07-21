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
        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['employee_id', 'date'], 'idx_attendance_employee_date');
            $table->index(['company_id', 'date'], 'idx_attendance_company_date');
            $table->index('status', 'idx_attendance_status');
        });

        Schema::table('payslips', function (Blueprint $table) {
            $table->index(['employee_id'], 'idx_payslip_employee');
            $table->index(['payroll_run_id'], 'idx_payslip_run');
            $table->index(['company_id'], 'idx_payslip_company');
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->index(['employee_id', 'status'], 'idx_leave_employee_status');
            $table->index(['company_id', 'status'], 'idx_leave_company_status');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'read_at'], 'idx_notification_user_read');
        });

        Schema::table('task_assignments', function (Blueprint $table) {
            $table->index(['employee_id', 'status'], 'idx_task_assignment_employee_status');
            $table->index(['task_id'], 'idx_task_assignment_task');
        });

        Schema::table('task_files', function (Blueprint $table) {
            $table->index(['task_id', 'type'], 'idx_task_file_task_type');
        });

        Schema::table('employee_salary_components', function (Blueprint $table) {
            $table->index(['employee_id'], 'idx_emp_salary_comp_employee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('idx_attendance_employee_date');
            $table->dropIndex('idx_attendance_company_date');
            $table->dropIndex('idx_attendance_status');
        });

        Schema::table('payslips', function (Blueprint $table) {
            $table->dropIndex('idx_payslip_employee');
            $table->dropIndex('idx_payslip_run');
            $table->dropIndex('idx_payslip_company');
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropIndex('idx_leave_employee_status');
            $table->dropIndex('idx_leave_company_status');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('idx_notification_user_read');
        });

        Schema::table('task_assignments', function (Blueprint $table) {
            $table->dropIndex('idx_task_assignment_employee_status');
            $table->dropIndex('idx_task_assignment_task');
        });

        Schema::table('task_files', function (Blueprint $table) {
            $table->dropIndex('idx_task_file_task_type');
        });

        Schema::table('employee_salary_components', function (Blueprint $table) {
            $table->dropIndex('idx_emp_salary_comp_employee');
        });
    }
};
