<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->dropUnique(['agreement_reference']);
            $table->renameColumn('agreement_reference', 'agreement_series');
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->unique('agreement_series');
        });
    }

    public function down(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->dropUnique(['agreement_series']);
            $table->renameColumn('agreement_series', 'agreement_reference');
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->unique('agreement_reference');
        });
    }
};
