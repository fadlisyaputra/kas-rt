<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ronda_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ronda_schedule_id')->constrained('ronda_schedules')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Petugas asli
            $table->enum('status', ['hadir', 'izin', 'sakit', 'tidak_hadir'])->default('tidak_hadir');
            $table->timestamp('attendance_time')->nullable(); // Waktu absensi dicatat
            $table->text('notes')->nullable(); // Catatan / alasan
            // Pengganti
            $table->foreignId('substitute_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('substitute_reason')->nullable();
            $table->timestamps();

            $table->unique(['ronda_schedule_id', 'user_id']); // Satu absensi per petugas per jadwal
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ronda_attendances');
    }
};
