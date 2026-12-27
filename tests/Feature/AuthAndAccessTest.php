<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_tamu_yang_membuka_halaman_admin_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/posts')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_admin_dan_editor_dapat_login_dan_logout(): void
    {
        $this->get('/login')->assertOk()->assertSee('Login Admin');

        $this->post('/login', [
            'email' => 'admin@itn.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, Admin ITN');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'editor@itn.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isEditor());

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, Editor ITN');
    }

    public function test_login_dengan_kredensial_salah_ditolak_dan_divalidasi(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'admin@itn.ac.id',
                'password' => 'kata-sandi-salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->from('/login')
            ->post('/login', [
                'email' => 'bukan-email',
                'password' => '',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_pengguna_terautentikasi_dapat_kembali_ke_dashboard_dari_halaman_login(): void
    {
        $admin = User::where('email', 'admin@itn.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->get('/login')
            ->assertRedirect('/admin');
    }
}
