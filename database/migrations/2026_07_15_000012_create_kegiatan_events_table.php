<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->string('category'); // Kerja Bakti, Rapat Warga, Senam Bersama, Perayaan 17an
            $table->dateTime('event_datetime');
            $table->string('location');
            $table->decimal('budget', 12, 2)->default(0);
            $table->text('description');
            $table->enum('status', ['planned', 'ongoing', 'completed', 'cancelled'])->default('planned');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_events');
    }
};
