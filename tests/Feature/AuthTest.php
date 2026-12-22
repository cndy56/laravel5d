<?php

namespace Tests\Feature;

use Database\Seeders\UserRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function loginSebagai(string $role, string $password = 'beautystock123')
    {
        $this->seed(UserRoleSeeder::class);

        return $this->from('/login')->post('/login', [
            'email' => "$role@beautystock.test",
            'password' => $password,
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_admin_bisa_membuka_halaman_admin(): void
    {
        $this->loginSebagai('admin')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('BeautyStock');
        $this->get('/admin')->assertOk();
    }

    public function test_kasir_ditolak_dari_halaman_admin(): void
    {
        $this->loginSebagai('kasir')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
        $this->get('/admin')->assertForbidden();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->loginSebagai('admin', 'salah')->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->loginSebagai('admin');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
