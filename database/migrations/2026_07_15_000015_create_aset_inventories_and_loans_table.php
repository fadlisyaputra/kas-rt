<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();
            $table->string('name'); // Tenda RT, Kursi Lipat, Sound System, Terpal, Mesin Potong Rumput
            $table->string('category');
            $table->integer('total_qty');
            $table->integer('available_qty');
            $table->string('condition')->default('Baik');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('aset_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('aset_inventory_id')->constrained('aset_inventories')->onDelete('cascade');
            $table->integer('qty');
            $table->date('borrow_date');
            $table->date('return_date_expected');
            $table->date('return_date_actual')->nullable();
            $table->enum('status', ['pending', 'borrowed', 'returned', 'rejected'])->default('pending');
            $table->text('purpose');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_loans');
        Schema::dropIfExists('aset_inventories');
    }
};
