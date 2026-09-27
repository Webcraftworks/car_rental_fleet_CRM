<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropUnique(['registration_number']);
            $table->dropIndex(['name', 'email', 'registration_number']);
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->renameColumn('registration_number', 'owner_series');
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->string('owner_series')->nullable()->change();
            $table->string('state')->nullable()->after('city');
            $table->string('pin_code')->nullable()->after('bank_account_number');
            $table->string('ifsc_code')->nullable()->after('pin_code');
            $table->unique('owner_series');
            $table->index(['name', 'email', 'owner_series']);
        });
    }

    public function down(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropUnique(['owner_series']);
            $table->dropIndex(['name', 'email', 'owner_series']);
            $table->dropColumn(['state', 'pin_code', 'ifsc_code']);
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->renameColumn('owner_series', 'registration_number');
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->unique('registration_number');
            $table->index(['name', 'email', 'registration_number']);
        });
    }
};
