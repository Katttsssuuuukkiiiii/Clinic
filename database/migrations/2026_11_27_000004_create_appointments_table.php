<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->bigIncrements('appointment_ID');
            $table->foreignId('user_ID')->constrained('users', 'user_ID')->cascadeOnDelete();
            $table->foreignId('doctor_ID')->constrained('doctors', 'doctor_ID')->cascadeOnDelete();
            $table->foreignId('room_ID')->constrained('rooms', 'room_ID')->cascadeOnDelete();
            $table->date('appointment_date');
            $table->string('appointment_time');
            $table->string('reason');
            $table->enum('status', ['Pending', 'Approved', 'Completed', 'Cancelled'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
