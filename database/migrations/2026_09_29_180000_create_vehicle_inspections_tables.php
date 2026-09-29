<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('phase', ['onboarding', 'offboarding'])->default('onboarding');
            $table->dateTime('happened_at');
            $table->string('location')->nullable();
            $table->decimal('odometer', 12, 1)->nullable();
            $table->unsignedTinyInteger('fuel_level')->nullable();
            $table->string('exterior_condition')->nullable();
            $table->string('interior_condition')->nullable();
            $table->string('engine_condition')->nullable();
            $table->text('damage_notes')->nullable();
            $table->json('accessories')->nullable();
            $table->boolean('owner_acknowledged')->default(false);
            $table->string('owner_signature_name')->nullable();
            $table->timestamps();

            $table->unique(['vehicle_id', 'phase']);
            $table->index(['phase', 'happened_at']);
        });

        Schema::create('vehicle_inspection_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_inspection_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();

            $table->index(['vehicle_inspection_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_inspection_photos');
        Schema::dropIfExists('vehicle_inspections');
    }
};
