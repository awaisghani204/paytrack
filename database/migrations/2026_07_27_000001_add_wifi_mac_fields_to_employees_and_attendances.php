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
            if (!Schema::hasColumn('employees', 'mac_address')) {
                $table->string('mac_address', 17)->nullable()->index()->after('email');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'check_in_mac')) {
                $table->string('check_in_mac', 17)->nullable()->after('check_in_time');
            }
            if (!Schema::hasColumn('attendances', 'check_out_mac')) {
                $table->string('check_out_mac', 17)->nullable()->after('check_out_time');
            }
            if (!Schema::hasColumn('attendances', 'verification_method')) {
                $table->string('verification_method', 30)->default('manual')->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'mac_address')) {
                $table->dropColumn('mac_address');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('attendances', 'check_in_mac')) {
                $columnsToDrop[] = 'check_in_mac';
            }
            if (Schema::hasColumn('attendances', 'check_out_mac')) {
                $columnsToDrop[] = 'check_out_mac';
            }
            if (Schema::hasColumn('attendances', 'verification_method')) {
                $columnsToDrop[] = 'verification_method';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
