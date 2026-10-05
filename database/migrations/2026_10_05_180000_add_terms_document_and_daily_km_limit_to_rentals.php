<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->decimal('km_limit_per_day', 10, 2)->nullable()->after('late_fee_per_day');
            $table->string('terms_document_path')->nullable()->after('terms');
            $table->string('terms_document_name')->nullable()->after('terms_document_path');
            $table->string('terms_document_mime')->nullable()->after('terms_document_name');
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn([
                'km_limit_per_day',
                'terms_document_path',
                'terms_document_name',
                'terms_document_mime',
            ]);
        });
    }
};
