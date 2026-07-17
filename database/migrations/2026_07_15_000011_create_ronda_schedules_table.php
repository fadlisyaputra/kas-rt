<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ronda_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('day_name'); // Senin, Selasa, ... Minggu
            $table->date('schedule_date');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('shift_group')->default('Kelompok 1');
            $table->enum('attendance_status', ['scheduled', 'present', 'absent', 'permission'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ronda_schedules');
    }
};
