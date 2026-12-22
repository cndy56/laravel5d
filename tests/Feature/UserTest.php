<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\BeautyStockSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $kasir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyStockSeeder::class);
        $this->admin = User::where('role', 'admin')->first();
        $this->kasir = User::where('role', 'kasir')->first();
        $this->actingAs($this->admin);
    }

    private function data(array $ubah = []): array
    {
        return array_merge([
            'name' => 'Kasir Baru',
            'email' => 'baru@beautystock.test',
            'role' => 'kasir',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ], $ubah);
    }

    public function test_tambah_edit_dan_hapus_user(): void
    {
        $this->get('/user')->assertOk()->assertSee('kasir@beautystock.test');
        $this->get('/user/create')->assertOk();

        $this->post('/user', $this->data())->assertRedirect('/user');
        $user = User::where('email', 'baru@beautystock.test')->firstOrFail();
        $this->assertSame('kasir', $user->role);
        $this->assertTrue(Hash::check('password-baru', $user->password));

        // Password dikosongkan, jadi password lama tetap berlaku
        $this->get("/user/$user->id/edit")->assertOk();
        $this->put("/user/$user->id", $this->data([
            'name' => 'Ganti Nama', 'password' => '', 'password_confirmation' => '',
        ]))->assertRedirect('/user');
        $this->assertSame('Ganti Nama', $user->fresh()->name);
        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));

        $this->delete("/user/$user->id")->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_validasi_user(): void
    {
        $this->post('/user', $this->data([
            'email' => 'kasir@beautystock.test', 'role' => 'bos', 'password_confirmation' => 'beda',
        ]))->assertSessionHasErrors(['email', 'role', 'password']);
    }

    public function test_admin_tidak_bisa_menghapus_atau_menurunkan_dirinya_sendiri(): void
    {
        $this->delete("/user/{$this->admin->id}")->assertSessionHas('error');
        $this->put("/user/{$this->admin->id}", $this->data(['email' => $this->admin->email, 'role' => 'kasir']));

        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    public function test_user_yang_punya_transaksi_tidak_bisa_dihapus(): void
    {
        $this->delete("/user/{$this->kasir->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->kasir->id]);
    }

    public function test_kasir_tidak_bisa_mengelola_user(): void
    {
        $this->actingAs($this->kasir);

        $this->get('/user')->assertForbidden();
        $this->post('/user', $this->data(['role' => 'admin']))->assertForbidden();
    }
}
