<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    private const BARU = ['password' => 'passwordBaru1', 'password_confirmation' => 'passwordBaru1'];

    public function test_admin_mereset_password_dan_hanya_sesi_user_itu_yang_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->create(['password' => 'passwordLama1']);

        foreach (['sesi-petugas' => $petugas->id, 'sesi-admin' => $admin->id] as $id => $userId) {
            DB::table('sessions')->insert([
                'id' => $id, 'user_id' => $userId, 'payload' => '', 'last_activity' => now()->timestamp,
            ]);
        }

        $this->actingAs($admin)
            ->patchJson("/api/users/{$petugas->id}/password", self::BARU)
            ->assertOk()
            ->assertJsonPath('data.id', $petugas->id)
            ->assertJsonMissingPath('data.password');

        $this->assertDatabaseMissing('sessions', ['id' => 'sesi-petugas']);
        $this->assertDatabaseHas('sessions', ['id' => 'sesi-admin']);

        $this->postJson('/api/auth/login', ['email' => $petugas->email, 'password' => 'passwordLama1'])
            ->assertStatus(422);
        $this->postJson('/api/auth/login', ['email' => $petugas->email, 'password' => 'passwordBaru1'])
            ->assertOk();
    }

    public function test_password_pendek_atau_konfirmasi_beda_ditolak(): void
    {
        $petugas = User::factory()->create(['password' => 'passwordLama1']);
        $this->actingAs(User::factory()->admin()->create());

        foreach ([
            ['password' => 'pendek', 'password_confirmation' => 'pendek'],
            ['password' => 'passwordBaru1', 'password_confirmation' => 'passwordBeda1'],
            ['password' => 'passwordBaru1'],
        ] as $input) {
            $this->patchJson("/api/users/{$petugas->id}/password", $input)
                ->assertStatus(422)
                ->assertJsonStructure(['error' => ['fields' => ['password']]]);
        }

        $this->assertTrue(Hash::check('passwordLama1', $petugas->fresh()->password));
    }

    public function test_petugas_ditolak_dan_user_tidak_ada_404(): void
    {
        $petugas = User::factory()->create();

        $this->actingAs($petugas)
            ->patchJson("/api/users/{$petugas->id}/password", self::BARU)
            ->assertStatus(403);

        $this->actingAs(User::factory()->admin()->create())
            ->patchJson('/api/users/999999/password', self::BARU)
            ->assertStatus(404);
    }
}
