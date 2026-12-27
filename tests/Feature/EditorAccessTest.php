<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $editor;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->editor = User::where('email', 'editor@itn.ac.id')->firstOrFail();
        $this->admin = User::where('email', 'admin@itn.ac.id')->firstOrFail();
    }

    public function test_editor_dapat_mengelola_konten_yang_diizinkan(): void
    {
        $this->actingAs($this->editor);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, Editor ITN')
            ->assertDontSee('Manajemen Pengguna');

        $this->get('/admin/posts')->assertOk()->assertSee('Daftar Konten');
        $this->get('/admin/posts/create')->assertOk()->assertSee('Tambah Konten');
        $this->get('/admin/researchers')->assertOk()->assertSee('Direktori Peneliti');
        $this->get('/admin/researchers/create')->assertOk()->assertSee('Tambah Peneliti');
        $this->get('/admin/publications')->assertOk()->assertSee('Daftar Publikasi');
        $this->get('/admin/publications/create')->assertOk()->assertSee('Tambah Publikasi');

        // Editor dapat membuat berita.
        $this->post('/admin/posts', [
            'title' => 'Pengumuman Uji Editor',
            'type' => 'pengumuman',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan dari editor.',
            'content' => 'Isi pengumuman yang dibuat oleh editor.',
            'published_at' => '2026-12-22T08:00',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('slug', 'pengumuman-uji-editor')->firstOrFail();
        $this->assertSame($this->editor->id, $post->user_id);

        // Editor dapat membuat data peneliti.
        $this->post('/admin/researchers', [
            'name' => 'Dr. Sinta Maharani, M.T.',
            'nidn' => '0011223344',
            'expertise' => 'Sistem Cerdas',
            'email' => 'sinta.maharani@itn.ac.id',
        ])->assertRedirect(route('admin.researchers.index'));

        $researcher = Researcher::where('nidn', '0011223344')->firstOrFail();

        // Editor dapat membuat publikasi.
        $this->post('/admin/publications', [
            'researcher_id' => $researcher->id,
            'title' => 'Publikasi Uji Editor',
            'type' => Publication::TYPE_RISET,
            'year' => 2026,
            'venue' => 'Jurnal Teknologi Nusantara',
            'abstract' => 'Abstrak publikasi yang dibuat oleh editor.',
        ])->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseHas('publications', [
            'slug' => 'publikasi-uji-editor',
            'researcher_id' => $researcher->id,
            'type' => Publication::TYPE_RISET,
        ]);

        $publication = Publication::where('slug', 'publikasi-uji-editor')->firstOrFail();

        $this->get("/admin/publications/{$publication->id}/edit")->assertOk();
        $this->get("/admin/researchers/{$researcher->id}/edit")->assertOk();
        $this->get("/admin/posts/{$post->id}/edit")->assertOk();

        $this->delete("/admin/posts/{$post->id}")->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_editor_ditolak_403_di_manajemen_pengguna_dan_modul_khusus_admin(): void
    {
        $this->actingAs($this->editor);

        // Manajemen pengguna (termasuk seluruh aksi tulis) wajib 403 untuk editor.
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/users/create')->assertForbidden();
        $this->get("/admin/users/{$this->admin->id}/edit")->assertForbidden();
        $this->post('/admin/users', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@itn.ac.id',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->put("/admin/users/{$this->admin->id}", [
            'name' => 'Diubah Editor',
            'email' => $this->admin->email,
            'role' => 'editor',
        ])->assertForbidden();
        $this->delete("/admin/users/{$this->admin->id}")->assertForbidden();

        // Modul khusus admin lainnya juga 403 untuk editor.
        $this->get('/admin/study-programs')->assertForbidden();
        $this->get('/admin/study-programs/create')->assertForbidden();
        $this->post('/admin/study-programs', [
            'name' => 'Program Tidak Boleh',
            'degree' => 'S1',
            'accreditation' => 'Baik',
            'description' => 'Tidak boleh dibuat editor.',
        ])->assertForbidden();

        $this->get('/admin/facilities')->assertForbidden();
        $this->get('/admin/facilities/create')->assertForbidden();
        $this->post('/admin/facilities', [
            'name' => 'Fasilitas Tidak Boleh',
            'description' => 'Tidak boleh dibuat editor.',
        ])->assertForbidden();
    }
}
