<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('registration_number')->nullable()->change();
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable()->change();
            $table->string('name')->nullable()->change();
            $table->string('registration_number')->nullable()->change();
            $table->string('make')->nullable()->change();
            $table->string('model')->nullable()->change();
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable()->change();
            $table->string('agreement_reference')->nullable()->change();
            $table->date('start_date')->nullable()->change();
            $table->date('end_date')->nullable()->change();
        });

        Schema::table('agreement_payments', function (Blueprint $table) {
            $table->date('payment_date')->nullable()->change();
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->foreign('owner_id')->references('id')->on('owners')->cascadeOnDelete();
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->foreign('owner_id')->references('id')->on('owners')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
        });

        Schema::table('owners', function (Blueprint $table) {
            $table->string('name')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
            $table->string('registration_number')->nullable(false)->change();
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable(false)->change();
            $table->string('name')->nullable(false)->change();
            $table->string('registration_number')->nullable(false)->change();
            $table->string('make')->nullable(false)->change();
            $table->string('model')->nullable(false)->change();
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable(false)->change();
            $table->string('agreement_reference')->nullable(false)->change();
            $table->date('start_date')->nullable(false)->change();
            $table->date('end_date')->nullable(false)->change();
        });

        Schema::table('agreement_payments', function (Blueprint $table) {
            $table->date('payment_date')->nullable(false)->change();
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->foreign('owner_id')->references('id')->on('owners')->cascadeOnDelete();
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->foreign('owner_id')->references('id')->on('owners')->cascadeOnDelete();
        });
    }
};
