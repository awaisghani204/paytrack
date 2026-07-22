<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->string('status', 30)->default('not_started')->change();
            $table->timestamp('started_at')->nullable()->after('employee_note');
            $table->timestamp('completed_at')->nullable()->after('submitted_at');
        });

        // Migrate existing status values
        DB::table('task_assignments')->where('status', 'assigned')->update(['status' => 'not_started']);
        DB::table('task_assignments')->where('status', 'submitted')->update(['status' => 'in_review']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('task_assignments')->where('status', 'not_started')->update(['status' => 'assigned']);
        DB::table('task_assignments')->where('status', 'in_review')->update(['status' => 'submitted']);
        DB::table('task_assignments')->where('status', 'in_progress')->update(['status' => 'assigned']);
        DB::table('task_assignments')->where('status', 'completed')->update(['status' => 'submitted']);

        Schema::table('task_assignments', function (Blueprint $table) {
            $table->dropColumn(['started_at', 'completed_at']);
            $table->enum('status', ['assigned', 'submitted'])->default('assigned')->change();
        });
    }
};
