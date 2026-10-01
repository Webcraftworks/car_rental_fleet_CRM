<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->index(['status', 'id'], 'customers_status_id_index');
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->index(['status', 'id'], 'owners_status_id_index');
            $table->index(['agreement_state', 'id'], 'owners_agreement_state_id_index');
            $table->index(['status', 'agreement_state', 'id'], 'owners_status_agreement_id_index');
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->index(['status', 'id'], 'vehicles_status_id_index');
            $table->index(['owner_id', 'id'], 'vehicles_owner_id_id_index');
            $table->index(['owner_id', 'status', 'id'], 'vehicles_owner_status_id_index');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->index(['status', 'id'], 'rentals_status_id_index');
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->index(['status', 'id'], 'agreements_status_id_index');
            $table->index(['owner_id', 'id'], 'agreements_owner_id_id_index');
            $table->index(['owner_id', 'status', 'id'], 'agreements_owner_status_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex('customers_status_id_index');
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->dropIndex('owners_status_id_index');
            $table->dropIndex('owners_agreement_state_id_index');
            $table->dropIndex('owners_status_agreement_id_index');
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropIndex('vehicles_status_id_index');
            $table->dropIndex('vehicles_owner_id_id_index');
            $table->dropIndex('vehicles_owner_status_id_index');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropIndex('rentals_status_id_index');
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->dropIndex('agreements_status_id_index');
            $table->dropIndex('agreements_owner_id_id_index');
            $table->dropIndex('agreements_owner_status_id_index');
        });
    }
};
