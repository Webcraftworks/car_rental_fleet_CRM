<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service_type');
            $table->text('description')->nullable();
            $table->date('service_date');
            $table->date('next_due_date')->nullable();
            $table->string('vendor')->nullable();
            $table->decimal('cost', 12, 2)->default(0);
            $table->unsignedInteger('downtime_days')->default(0);
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'overdue'])->default('scheduled');
            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->string('document_mime')->nullable();
            $table->unsignedBigInteger('document_size')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['vehicle_id', 'status', 'service_date']);
            $table->index(['vehicle_id', 'next_due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenances');
    }
};
