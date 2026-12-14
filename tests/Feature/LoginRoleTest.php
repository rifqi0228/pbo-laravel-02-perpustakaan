<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginRoleTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function login(string $url, User $user)
    {
        return $this->post($url, ['email' => $user->email, 'password' => 'password']);
    }

    public function test_dua_halaman_login_bisa_dibuka(): void
    {
        $this->get('/login')->assertOk()->assertSee('Login User');
        $this->get('/admin/login')->assertOk()->assertSee('Login Admin');
    }

    public function test_admin_masuk_ke_dashboard_admin(): void
    {
        $admin = $this->akun('admin');

        $this->login('/admin/login', $admin)->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Kelola Anggota');
        $this->get('/dashboard')->assertRedirect('/admin/dashboard');
        $this->get('/members')->assertOk();
    }

    public function test_user_masuk_ke_dashboard_user(): void
    {
        $this->login('/login', $this->akun('user'))->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertDontSee('Kelola Anggota');
        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_akun_tidak_bisa_login_di_halaman_yang_salah(): void
    {
        $this->login('/admin/login', $this->akun('user'))->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->login('/login', $this->akun('admin'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login_dan_admin_bisa_logout(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/dashboard')->assertRedirect('/login');

        $this->actingAs($this->akun('admin'))->post('/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_pendaftar_tidak_bisa_menjadi_admin(): void
    {
        $this->post('/register', [
            'name' => 'Coba', 'email' => 'coba@example.com', 'role' => 'admin',
            'password' => 'password', 'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'coba@example.com', 'role' => 'user']);
    }
}
