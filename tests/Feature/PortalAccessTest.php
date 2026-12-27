<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. Halaman utama dapat diakses publik.
     */
    public function test_public_homepage_can_be_accessed(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * 2. Pengunjung diarahkan ke login saat membuka dashboard.
     */
    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    /**
     * 3. Admin dapat membuka manajemen pengguna.
     */
    public function test_admin_can_access_user_management(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-test@example.com',
            'password' => 'Password123!',
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
    }

    /**
     * 4. Editor dapat membuka manajemen berita.
     */
    public function test_editor_can_access_news_management(): void
    {
        $editor = User::create([
            'name' => 'Editor Test',
            'email' => 'editor-test@example.com',
            'password' => 'Password123!',
            'role' => 'Editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin/news');

        $response->assertStatus(200);
    }

    /**
     * 5. Editor tidak dapat membuka manajemen pengguna.
     */
    public function test_editor_cannot_access_user_management(): void
    {
        $editor = User::create([
            'name' => 'Editor Test',
            'email' => 'editor-test@example.com',
            'password' => 'Password123!',
            'role' => 'Editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin/users');

        $response->assertForbidden();
        $response->assertSee('Anda tidak memiliki akses ke halaman ini.');
    }
}