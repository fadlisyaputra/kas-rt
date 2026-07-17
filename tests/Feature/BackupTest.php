<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_backup_route()
    {
        $response = $this->post(route('settings.backup'));

        $response->assertRedirect('/login');
    }

    public function test_warga_cannot_access_backup_route()
    {
        $warga = User::factory()->create([
            'role' => 'warga'
        ]);

        $response = $this->actingAs($warga)->post(route('settings.backup'));

        $response->assertStatus(403);
    }

    public function test_superadmin_or_rt_cannot_backup_in_memory_database_but_redirects_with_error()
    {
        $rt = User::factory()->create([
            'role' => 'rt'
        ]);

        // When running in testing with sqlite :memory:, it should throw and redirect with error
        $response = $this->actingAs($rt)->post(route('settings.backup'));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Gagal mem-backup database: Tidak dapat mem-backup database in-memory.');
    }
}
