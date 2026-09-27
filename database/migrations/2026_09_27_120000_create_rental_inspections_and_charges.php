<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->decimal('late_fee_per_day', 12, 2)->default(0)->after('security_deposit');
        });

        Schema::create('rental_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->enum('phase', ['pickup', 'return']);
            $table->dateTime('happened_at');
            $table->string('location')->nullable();
            $table->decimal('odometer', 12, 1)->nullable();
            $table->unsignedTinyInteger('fuel_level')->nullable();
            $table->string('exterior_condition')->nullable();
            $table->string('interior_condition')->nullable();
            $table->text('damage_notes')->nullable();
            $table->json('accessories')->nullable();
            $table->boolean('customer_acknowledged')->default(false);
            $table->string('customer_signature_name')->nullable();
            $table->boolean('vehicle_damaged')->default(false);
            $table->timestamps();

            $table->unique(['rental_id', 'phase']);
            $table->index(['phase', 'happened_at']);
        });

        Schema::create('rental_inspection_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_inspection_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();

            $table->index(['rental_inspection_id', 'created_at']);
        });

        Schema::create('rental_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rental_inspection_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('charge_type', ['late_fee', 'damage', 'fuel', 'cleaning', 'traffic_fine', 'other']);
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->timestamps();

            $table->index(['rental_id', 'charge_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_charges');
        Schema::dropIfExists('rental_inspection_photos');
        Schema::dropIfExists('rental_inspections');

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('late_fee_per_day');
        });
    }
};