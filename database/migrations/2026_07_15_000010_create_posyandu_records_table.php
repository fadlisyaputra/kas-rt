<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posyandu_records', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['balita', 'lansia', 'ibu_hamil']);
            $table->string('patient_name');
            $table->string('parent_or_family_name')->nullable();
            $table->integer('age_months_or_years');
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->string('blood_pressure')->nullable(); // For lansia/ibu hamil
            $table->text('health_notes')->nullable();
            $table->date('checkup_date');
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posyandu_records');
    }
};
