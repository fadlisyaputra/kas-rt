<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ronda_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ronda_schedule_id')->constrained('ronda_schedules')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['ronda_schedule_id', 'user_id']); // Satu warga hanya sekali per jadwal
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ronda_members');
    }
};
