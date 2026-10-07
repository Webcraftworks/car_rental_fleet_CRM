<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_cookie_consents', function (Blueprint $table) {
            $table->id();
            $table->uuid('visitor_id')->index();
            $table->string('decision', 24);
            $table->boolean('essential')->default(true);
            $table->boolean('preferences')->default(false);
            $table->boolean('analytics')->default(false);
            $table->boolean('marketing')->default(false);
            $table->string('page_path', 500)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('consented_at')->useCurrent();
            $table->index('consented_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_cookie_consents');
    }
};
