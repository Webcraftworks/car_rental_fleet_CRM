<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payment_number')->unique();
            $table->enum('transaction_type', ['payment', 'refund']);
            $table->enum('category', ['rental', 'security_deposit', 'additional_charge']);
            $table->dateTime('payment_date');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 40);
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['posted', 'voided'])->default('posted');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['rental_id', 'payment_date']);
            $table->index(['category', 'transaction_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_payments');
    }
};
