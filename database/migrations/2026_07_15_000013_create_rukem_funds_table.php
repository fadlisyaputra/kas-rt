<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rukem_funds', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['iuran_duka', 'santunan_disalurkan']);
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('deceased_name')->nullable(); // For santunan
            $table->decimal('amount', 12, 2);
            $table->date('transaction_date');
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rukem_funds');
    }
};
