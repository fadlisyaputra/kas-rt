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
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('iuran_type_id')->constrained('iuran_types')->onDelete('cascade');
            $table->integer('period_month');
            $table->integer('period_year');
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['unpaid', 'pending', 'paid'])->default('unpaid');
            $table->foreignId('iuran_payment_id')->nullable()->constrained('iuran_payments')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
