<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('motor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained();
            $table->foreignId('service_id')->constrained();
            $table->text('keluhan')->nullable();
            $table->unsignedInteger('jarak_tempuh');
            $table->string('status')->default('pending'); // pending, on_progress, waiting_payment, complete
            $table->dateTime('estimasi_selesai')->nullable();
            $table->boolean('reschedule_diminta')->default(false);
            $table->timestamps(); // created_at dipakai sebagai waktu_pesan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
