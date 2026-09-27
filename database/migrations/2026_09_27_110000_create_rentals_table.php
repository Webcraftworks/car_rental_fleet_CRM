<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_number')->nullable()->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->enum('rental_type', ['daily', 'weekly', 'monthly', 'custom', 'long_term'])->default('daily');
            $table->dateTime('starts_at');
            $table->dateTime('expected_return_at');
            $table->dateTime('actual_return_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->string('pickup_location')->nullable();
            $table->string('dropoff_location')->nullable();
            $table->decimal('rate', 12, 2)->default(0);
            $table->unsignedInteger('billable_units')->default(1);
            $table->decimal('base_amount', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('additional_charges', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('security_deposit', 12, 2)->default(0);
            $table->decimal('advance_paid', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('balance_amount', 12, 2)->default(0);
            $table->enum('status', ['draft', 'confirmed', 'ongoing', 'extended', 'completed', 'cancelled', 'overdue'])->default('draft');
            $table->text('terms')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['vehicle_id', 'status', 'starts_at', 'expected_return_at'], 'rentals_vehicle_schedule_index');
            $table->index(['customer_id', 'status']);
            $table->index(['status', 'starts_at']);
        });

        Schema::create('rental_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type');
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->text('message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['rental_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_histories');
        Schema::dropIfExists('rentals');
    }
};