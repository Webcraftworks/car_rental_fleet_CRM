<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->string('vehicle_reference')->nullable();
            $table->string('agreement_reference')->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_days')->nullable();
            $table->decimal('monthly_rent', 12, 2)->default(0);
            $table->unsignedTinyInteger('payment_due_day')->default(1);
            $table->decimal('security_deposit', 12, 2)->default(0);
            $table->enum('status', ['draft', 'active', 'expiring_soon', 'expired', 'terminated'])->default('draft');
            $table->enum('renewal_option', ['none', 'auto_renewal', 'manual_review'])->default('none');
            $table->boolean('renewal_active')->default(false);
            $table->date('expiry_date')->nullable();
            $table->date('next_renewal_date')->nullable();
            $table->text('terms')->nullable();
            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('parent_agreement_id')->nullable()->constrained('agreements')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_id', 'status']);
            $table->index(['owner_id', 'end_date']);
            $table->index(['status', 'expiry_date']);
        });

        Schema::create('agreement_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type');
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->text('message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('agreement_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained()->cascadeOnDelete();
            $table->date('payment_date');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('reference')->nullable();
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agreement_payments');
        Schema::dropIfExists('agreement_histories');
        Schema::dropIfExists('agreements');
    }
};
