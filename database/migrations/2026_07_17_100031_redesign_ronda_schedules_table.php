<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old table completely and recreate with full schema
        Schema::dropIfExists('ronda_schedules');

        Schema::create('ronda_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('schedule_date');
            $table->string('day_name'); // Senin, Selasa, dst.
            $table->time('start_time')->default('21:00:00');
            $table->time('end_time')->default('05:00:00');
            $table->string('shift_group')->default('Kelompok 1'); // Kelompok 1, 2, 3...
            $table->text('notes')->nullable(); // Catatan khusus jadwal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ronda_schedules');
        // Recreate original simple table
        Schema::create('ronda_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('day_name');
            $table->date('schedule_date');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('shift_group')->default('Kelompok 1');
            $table->enum('attendance_status', ['scheduled', 'present', 'absent', 'permission'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
};
