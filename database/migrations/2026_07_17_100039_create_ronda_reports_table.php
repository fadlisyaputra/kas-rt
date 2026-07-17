<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ronda_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ronda_schedule_id')->constrained('ronda_schedules')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Pelapor
            $table->enum('kondisi', ['aman', 'waspada', 'darurat'])->default('aman');
            $table->text('kondisi_lingkungan'); // Deskripsi kondisi
            $table->text('kejadian')->nullable(); // Kejadian ditemukan
            $table->text('catatan')->nullable(); // Catatan lainnya
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ronda_reports');
    }
};
