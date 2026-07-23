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
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->string('client_review', 30)->nullable()->after('completed_at');
            $table->text('client_review_note')->nullable()->after('client_review');
            $table->timestamp('client_reviewed_at')->nullable()->after('client_review_note');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->dropColumn(['client_review', 'client_review_note', 'client_reviewed_at']);
        });
    }
};
