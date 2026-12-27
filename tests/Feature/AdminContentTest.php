<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@itn.ac.id')->firstOrFail();
    }

    public function test_admin_dapat_mengelola_peneliti_dengan_validasi_server(): void
    {
        $existing = Researcher::query()->firstOrFail();

        $this->actingAs($this->admin);

        $this->get('/admin/researchers')->assertOk()->assertSee('Direktori Peneliti');
        $this->get('/admin/researchers/create')->assertOk()->assertSee('Tambah Peneliti');

        $before = Researcher::count();

        $this->post('/admin/researchers', [
            'name' => '',
            'nidn' => $existing->nidn,
            'expertise' => '',
            'email' => 'bukan-email',
        ])->assertSessionHasErrors(['name', 'nidn', 'expertise', 'email']);

        $this->assertSame($before, Researcher::count());

        $program = StudyProgram::query()->firstOrFail();

        $this->post('/admin/researchers', [
            'name' => 'Dr. Rizky Pratama, M.Kom.',
            'nidn' => '0099887766',
            'study_program_id' => $program->id,
            'position' => 'Lektor',
            'expertise' => 'Rekayasa Perangkat Lunak',
            'email' => 'rizky.pratama@itn.ac.id',
            'bio' => 'Peneliti rekayasa perangkat lunak dan arsitektur sistem terdistribusi.',
        ])->assertRedirect(route('admin.researchers.index'));

        $this->assertDatabaseHas('researchers', [
            'nidn' => '0099887766',
            'name' => 'Dr. Rizky Pratama, M.Kom.',
            'study_program_id' => $program->id,
        ]);

        $created = Researcher::where('nidn', '0099887766')->firstOrFail();

        $this->get("/admin/researchers/{$created->id}/edit")
            ->assertOk()
            ->assertSee('Dr. Rizky Pratama, M.Kom.');

        $this->put("/admin/researchers/{$created->id}", [
            'name' => 'Dr. Rizky Pratama, M.Kom.',
            'nidn' => '0099887766',
            'study_program_id' => $program->id,
            'position' => 'Lektor Kepala',
            'expertise' => 'Rekayasa Perangkat Lunak & Cloud',
            'email' => 'rizky.pratama@itn.ac.id',
            'bio' => 'Profil diperbarui.',
        ])->assertRedirect(route('admin.researchers.index'));

        $this->assertDatabaseHas('researchers', [
            'id' => $created->id,
            'position' => 'Lektor Kepala',
            'expertise' => 'Rekayasa Perangkat Lunak & Cloud',
        ]);

        $this->delete("/admin/researchers/{$created->id}")
            ->assertRedirect(route('admin.researchers.index'));

        $this->assertDatabaseMissing('researchers', ['id' => $created->id]);
    }

    public function test_admin_dapat_mengelola_publikasi_dengan_validasi_dan_slug_unik(): void
    {
        $researcher = Researcher::query()->firstOrFail();

        $this->actingAs($this->admin);

        $this->get('/admin/publications')->assertOk()->assertSee('Daftar Publikasi');
        $this->get('/admin/publications/create')->assertOk()->assertSee('Tambah Publikasi');

        $before = Publication::count();

        $this->post('/admin/publications', [
            'researcher_id' => 999999,
            'title' => '',
            'type' => 'Paten',
            'year' => 1800,
            'venue' => '',
            'abstract' => '',
            'doi_url' => 'bukan-url',
        ])->assertSessionHasErrors(['researcher_id', 'title', 'type', 'year', 'venue', 'abstract', 'doi_url']);

        $this->assertSame($before, Publication::count());

        $payload = [
            'researcher_id' => $researcher->id,
            'title' => 'Model Prediksi Beban Energi Berbasis Pembelajaran Mesin',
            'type' => Publication::TYPE_JURNAL,
            'year' => 2026,
            'venue' => 'Jurnal Teknologi Nusantara',
            'publisher' => 'ITN Press',
            'identifier' => '10.1234/ITN.2026.0001',
            'keywords' => 'Energi, Machine Learning, Prediksi Beban',
            'abstract' => 'Penelitian ini mengembangkan model prediksi beban energi listrik.',
            'doi_url' => 'https://doi.org/10.1234/ITN.2026.0001',
        ];

        $this->post('/admin/publications', $payload)
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseHas('publications', [
            'title' => $payload['title'],
            'slug' => 'model-prediksi-beban-energi-berbasis-pembelajaran-mesin',
            'researcher_id' => $researcher->id,
            'type' => Publication::TYPE_JURNAL,
            'year' => 2026,
        ]);

        // Slug harus tetap unik bila judul sama ditambahkan lagi.
        $this->post('/admin/publications', $payload)
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseHas('publications', [
            'slug' => 'model-prediksi-beban-energi-berbasis-pembelajaran-mesin-2',
        ]);

        $created = Publication::where('slug', 'model-prediksi-beban-energi-berbasis-pembelajaran-mesin')->firstOrFail();

        $this->get("/admin/publications/{$created->id}/edit")
            ->assertOk()
            ->assertSee('Model Prediksi Beban Energi Berbasis Pembelajaran Mesin');

        $this->put("/admin/publications/{$created->id}", array_merge($payload, [
            'title' => 'Model Prediksi Beban Energi Listrik Berbasis Pembelajaran Mesin',
            'type' => Publication::TYPE_PROSIDING,
            'year' => 2025,
        ]))->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseHas('publications', [
            'id' => $created->id,
            'title' => 'Model Prediksi Beban Energi Listrik Berbasis Pembelajaran Mesin',
            'type' => Publication::TYPE_PROSIDING,
            'year' => 2025,
        ]);

        $this->delete("/admin/publications/{$created->id}")
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseMissing('publications', ['id' => $created->id]);
    }

    public function test_admin_dapat_mengelola_berita_pengumuman_program_studi_dan_fasilitas(): void
    {
        $this->actingAs($this->admin);

        // Berita & pengumuman
        $this->get('/admin/posts')->assertOk()->assertSee('Daftar Konten');
        $this->get('/admin/posts/create')->assertOk()->assertSee('Tambah Konten');

        $this->post('/admin/posts', [
            'title' => '',
            'type' => 'tidak-valid',
            'content' => '',
        ])->assertSessionHasErrors(['title', 'type', 'content']);

        $this->post('/admin/posts', [
            'title' => 'ITN Luncurkan Program Riset Baru',
            'type' => 'berita',
            'category' => 'Riset',
            'excerpt' => '',
            'content' => 'Paragraf pertama berita uji coba.'."\n\n".'Paragraf kedua berita uji coba.',
            'published_at' => '2026-12-20T10:00',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'slug' => 'itn-luncurkan-program-riset-baru',
            'user_id' => $this->admin->id,
            'type' => 'berita',
        ]);

        $post = Post::where('slug', 'itn-luncurkan-program-riset-baru')->firstOrFail();

        $this->get("/admin/posts/{$post->id}/edit")->assertOk()->assertSee('ITN Luncurkan Program Riset Baru');

        $this->put("/admin/posts/{$post->id}", [
            'title' => 'ITN Luncurkan Program Riset Baru',
            'type' => 'pengumuman',
            'category' => 'Riset',
            'excerpt' => 'Ringkasan pengumuman.',
            'content' => 'Isi pengumuman terbaru.',
            'published_at' => '2026-12-21T09:00',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'type' => 'pengumuman',
            'excerpt' => 'Ringkasan pengumuman.',
        ]);

        $this->delete("/admin/posts/{$post->id}")->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        // Program studi
        $this->get('/admin/study-programs')->assertOk()->assertSee('Daftar Program Studi');
        $this->get('/admin/study-programs/create')->assertOk()->assertSee('Tambah Program Studi');

        $this->post('/admin/study-programs', [
            'name' => '',
            'degree' => 'S3',
            'accreditation' => '',
            'description' => '',
        ])->assertSessionHasErrors(['name', 'degree', 'accreditation', 'description']);

        $this->post('/admin/study-programs', [
            'name' => 'Teknik Kecerdasan Artifisial',
            'degree' => 'S1',
            'accreditation' => 'Baik Sekali',
            'faculty' => 'Fakultas Teknologi Informasi',
            'duration' => '8 Semester',
            'credits' => 144,
            'description' => 'Program studi baru bidang kecerdasan artifisial.',
            'highlights' => "Machine Learning\nVisi Komputer",
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::where('slug', 'teknik-kecerdasan-artifisial')->firstOrFail();
        $this->assertSame(['Machine Learning', 'Visi Komputer'], $program->highlights);

        $this->get("/admin/study-programs/{$program->id}/edit")->assertOk()->assertSee('Teknik Kecerdasan Artifisial');

        $this->put("/admin/study-programs/{$program->id}", [
            'name' => 'Teknik Kecerdasan Artifisial',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'faculty' => 'Fakultas Teknologi Informasi',
            'duration' => '8 Semester',
            'credits' => 146,
            'description' => 'Deskripsi diperbarui.',
            'highlights' => 'Machine Learning',
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'accreditation' => 'Unggul',
            'credits' => 146,
        ]);

        $this->delete("/admin/study-programs/{$program->id}")->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        // Fasilitas
        $this->get('/admin/facilities')->assertOk()->assertSee('Daftar Fasilitas');
        $this->get('/admin/facilities/create')->assertOk()->assertSee('Tambah Fasilitas');

        $this->post('/admin/facilities', [
            'name' => '',
            'description' => '',
        ])->assertSessionHasErrors(['name', 'description']);

        $this->post('/admin/facilities', [
            'name' => 'Laboratorium Komputasi Kuantum',
            'category' => 'Laboratorium Riset',
            'location' => 'Gedung Riset Terpadu, Lantai 5',
            'description' => 'Laboratorium untuk simulasi dan riset komputasi kuantum.',
            'highlights' => "Komputer kuantum\nLab kolaborasi",
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::where('slug', 'laboratorium-komputasi-kuantum')->firstOrFail();

        $this->get("/admin/facilities/{$facility->id}/edit")->assertOk()->assertSee('Laboratorium Komputasi Kuantum');

        $this->put("/admin/facilities/{$facility->id}", [
            'name' => 'Laboratorium Komputasi Kuantum',
            'category' => 'Laboratorium Riset',
            'location' => 'Gedung Riset Terpadu, Lantai 6',
            'description' => 'Lokasi diperbarui.',
            'highlights' => 'Komputer kuantum',
        ])->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'location' => 'Gedung Riset Terpadu, Lantai 6',
            'description' => 'Lokasi diperbarui.',
        ]);

        $this->delete("/admin/facilities/{$facility->id}")->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_admin_dapat_mengelola_pengguna(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/users')->assertOk()->assertSee('Daftar Pengguna');
        $this->get('/admin/users/create')->assertOk()->assertSee('Tambah Pengguna');

        $this->post('/admin/users', [
            'name' => '',
            'email' => 'admin@itn.ac.id',
            'role' => 'superadmin',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->post('/admin/users', [
            'name' => 'Editor Baru ITN',
            'email' => 'editor.baru@itn.ac.id',
            'role' => 'editor',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'editor.baru@itn.ac.id')->firstOrFail();
        $this->assertSame('editor', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        $this->get("/admin/users/{$created->id}/edit")->assertOk()->assertSee('Editor Baru ITN');

        $this->put("/admin/users/{$created->id}", [
            'name' => 'Editor Senior ITN',
            'email' => 'editor.baru@itn.ac.id',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $created->refresh();
        $this->assertSame('Editor Senior ITN', $created->name);
        $this->assertSame('admin', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        $this->delete("/admin/users/{$created->id}")->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_upload_gambar_disimpan_ke_disk_terkonfigurasi_dan_dibersihkan(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $this->assertSame($disk, Media::disk());

        $this->actingAs($this->admin);

        // Unggah foto peneliti ke disk default.
        $this->post('/admin/researchers', [
            'name' => 'Dr. Dwi Lestari, M.Si.',
            'nidn' => '0055667788',
            'expertise' => 'Material Komposit',
            'email' => 'dwi.lestari@itn.ac.id',
            'photo' => UploadedFile::fake()->image('foto.jpg', 120, 120),
        ])->assertRedirect(route('admin.researchers.index'));

        $researcher = Researcher::where('nidn', '0055667788')->firstOrFail();
        $oldPhoto = $researcher->photo;

        $this->assertNotNull($oldPhoto);
        $this->assertStringStartsWith('researchers/', $oldPhoto);
        Storage::disk($disk)->assertExists($oldPhoto);
        $this->assertSame(Storage::url($oldPhoto), $researcher->photo_url);

        // Ganti foto: berkas lama dihapus, berkas baru tersimpan.
        $this->put("/admin/researchers/{$researcher->id}", [
            'name' => 'Dr. Dwi Lestari, M.Si.',
            'nidn' => '0055667788',
            'expertise' => 'Material Komposit',
            'email' => 'dwi.lestari@itn.ac.id',
            'photo' => UploadedFile::fake()->image('foto-baru.png', 120, 120),
        ])->assertRedirect(route('admin.researchers.index'));

        $researcher->refresh();
        $newPhoto = $researcher->photo;

        $this->assertNotSame($oldPhoto, $newPhoto);
        Storage::disk($disk)->assertMissing($oldPhoto);
        Storage::disk($disk)->assertExists($newPhoto);
        $this->assertSame(Storage::url($newPhoto), $researcher->photo_url);

        // Hapus peneliti: foto ikut dihapus.
        $this->delete("/admin/researchers/{$researcher->id}")->assertRedirect(route('admin.researchers.index'));
        Storage::disk($disk)->assertMissing($newPhoto);

        // Unggah thumbnail berita.
        $this->post('/admin/posts', [
            'title' => 'Berita dengan Gambar Sampul',
            'type' => 'berita',
            'content' => 'Isi berita dengan gambar sampul.',
            'published_at' => '2026-12-23T10:00',
            'thumbnail' => UploadedFile::fake()->image('sampul.jpg', 320, 180),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('slug', 'berita-dengan-gambar-sampul')->firstOrFail();

        $this->assertNotNull($post->thumbnail);
        $this->assertStringStartsWith('posts/', $post->thumbnail);
        Storage::disk($disk)->assertExists($post->thumbnail);
        $this->assertSame(Storage::url($post->thumbnail), $post->thumbnail_url);

        // Ganti thumbnail berita: berkas lama dihapus.
        $oldThumbnail = $post->thumbnail;

        $this->put("/admin/posts/{$post->id}", [
            'title' => 'Berita dengan Gambar Sampul',
            'type' => 'berita',
            'content' => 'Isi berita dengan gambar sampul.',
            'published_at' => '2026-12-23T10:00',
            'thumbnail' => UploadedFile::fake()->image('sampul-baru.jpg', 320, 180),
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertNotSame($oldThumbnail, $post->thumbnail);
        Storage::disk($disk)->assertMissing($oldThumbnail);
        Storage::disk($disk)->assertExists($post->thumbnail);
        $this->assertSame(Storage::url($post->thumbnail), $post->thumbnail_url);

        $this->delete("/admin/posts/{$post->id}")->assertRedirect(route('admin.posts.index'));
        Storage::disk($disk)->assertMissing($post->thumbnail);

        // Unggah gambar fasilitas.
        $this->post('/admin/facilities', [
            'name' => 'Laboratorium Sistem Embedded',
            'category' => 'Laboratorium Riset',
            'location' => 'Gedung Riset Terpadu, Lantai 2',
            'description' => 'Laboratorium pengembangan sistem embedded.',
            'image' => UploadedFile::fake()->image('fasilitas.jpg', 320, 180),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::where('slug', 'laboratorium-sistem-embedded')->firstOrFail();

        $this->assertNotNull($facility->image);
        $this->assertStringStartsWith('facilities/', $facility->image);
        Storage::disk($disk)->assertExists($facility->image);
        $this->assertSame(Storage::url($facility->image), $facility->image_url);

        // Ganti gambar fasilitas: berkas lama dihapus.
        $oldImage = $facility->image;

        $this->put("/admin/facilities/{$facility->id}", [
            'name' => 'Laboratorium Sistem Embedded',
            'category' => 'Laboratorium Riset',
            'location' => 'Gedung Riset Terpadu, Lantai 3',
            'description' => 'Laboratorium pengembangan sistem embedded.',
            'image' => UploadedFile::fake()->image('fasilitas-baru.png', 320, 180),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertNotSame($oldImage, $facility->image);
        Storage::disk($disk)->assertMissing($oldImage);
        Storage::disk($disk)->assertExists($facility->image);
        $this->assertSame(Storage::url($facility->image), $facility->image_url);

        $this->delete("/admin/facilities/{$facility->id}")->assertRedirect(route('admin.facilities.index'));
        Storage::disk($disk)->assertMissing($facility->image);
    }
}
