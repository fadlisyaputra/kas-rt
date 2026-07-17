<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran_categories', function (Blueprint $table) {
            $table->enum('target_warga', ['semua', 'tetap', 'kontrak'])->default('semua')->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('iuran_categories', function (Blueprint $table) {
            $table->dropColumn('target_warga');
        });
    }
};
