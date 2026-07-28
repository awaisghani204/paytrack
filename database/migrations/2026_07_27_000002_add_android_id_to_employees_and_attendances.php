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
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'android_id')) {
                $table->string('android_id', 64)->nullable()->index()->after('email');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'check_in_device_id')) {
                $table->string('check_in_device_id', 64)->nullable()->after('check_in_time');
            }
            if (!Schema::hasColumn('attendances', 'check_out_device_id')) {
                $table->string('check_out_device_id', 64)->nullable()->after('check_out_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'android_id')) {
                $table->dropColumn('android_id');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('attendances', 'check_in_device_id')) {
                $columnsToDrop[] = 'check_in_device_id';
            }
            if (Schema::hasColumn('attendances', 'check_out_device_id')) {
                $columnsToDrop[] = 'check_out_device_id';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
