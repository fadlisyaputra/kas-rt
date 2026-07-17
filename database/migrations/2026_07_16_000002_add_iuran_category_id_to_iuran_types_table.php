<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran_types', function (Blueprint $table) {
            $table->unsignedBigInteger('iuran_category_id')->nullable()->after('id');
            $table->foreign('iuran_category_id')->references('id')->on('iuran_categories')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('iuran_types', function (Blueprint $table) {
            $table->dropForeign(['iuran_category_id']);
            $table->dropColumn('iuran_category_id');
        });
    }
};
