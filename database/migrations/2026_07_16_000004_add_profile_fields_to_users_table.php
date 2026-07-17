<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('umur')->nullable()->after('status_warga');
            $table->string('status_kk')->nullable()->after('umur');
            $table->string('jenis_kelamin')->nullable()->after('status_kk');
            $table->string('agama')->nullable()->after('jenis_kelamin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['umur', 'status_kk', 'jenis_kelamin', 'agama']);
        });
    }
};
