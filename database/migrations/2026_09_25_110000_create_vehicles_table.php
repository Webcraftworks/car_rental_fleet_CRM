<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('registration_number')->unique();
            $table->string('make');
            $table->string('model');
            $table->string('variant')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('color')->nullable();
            $table->string('fuel_type')->nullable();
            $table->unsignedTinyInteger('seating_capacity')->nullable();
            $table->date('attached_at')->nullable();
            $table->string('category')->nullable();
            $table->decimal('monthly_owner_rent', 12, 2)->default(0);
            $table->decimal('odometer', 12, 1)->nullable();
            $table->unsignedTinyInteger('fuel_level')->nullable();
            $table->string('location')->nullable();
            $table->enum('status', [
                'available',
                'reserved',
                'rented',
                'maintenance',
                'damaged',
                'inactive',
            ])->default('available');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_id', 'status']);
            $table->index(['make', 'model']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
