<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->index(['status', 'expected_return_at'], 'rentals_status_return_date_index');
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->index('start_date', 'agreements_start_date_index');
            $table->index('end_date', 'agreements_end_date_index');
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropIndex('rentals_status_return_date_index');
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->dropIndex('agreements_start_date_index');
            $table->dropIndex('agreements_end_date_index');
        });
    }
};
