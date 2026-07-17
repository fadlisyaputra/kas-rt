<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'bendahara', 'rt', 'sekretaris', 'warga') NOT NULL DEFAULT 'warga'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            // Demote any sekretaris users to warga before rolling back
            DB::table('users')->where('role', 'sekretaris')->update(['role' => 'warga']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'bendahara', 'rt', 'warga') NOT NULL DEFAULT 'warga'");
        }
    }
};

