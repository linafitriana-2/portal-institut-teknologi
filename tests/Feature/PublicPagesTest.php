<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_data_awal_memiliki_slug_dan_identitas_unik(): void
    {
        $this->assertSame(Post::count(), Post::query()->distinct()->count('slug'));
        $this->assertSame(Publication::count(), Publication::query()->distinct()->count('slug'));
        $this->assertSame(StudyProgram::count(), StudyProgram::query()->distinct()->count('slug'));
        $this->assertSame(Facility::count(), Facility::query()->distinct()->count('slug'));
        $this->assertSame(Researcher::count(), Researcher::query()->distinct()->count('nidn'));

        $this->assertGreaterThanOrEqual(8, Post::where('type', Post::TYPE_BERITA)->count());
        $this->assertGreaterThanOrEqual(5, Post::where('type', Post::TYPE_PENGUMUMAN)->count());
        $this->assertSame(12, Publication::count());

        Post::all()->each(function (Post $post): void {
            $this->assertNotEmpty($post->thumbnail);
            $this->assertFileExists(public_path($post->thumbnail));
            $this->assertNotEmpty($post->content);
        });

        Publication::with('researcher')->get()->each(function (Publication $publication): void {
            $this->assertContains($publication->type, Publication::TYPES);
            $this->assertNotNull($publication->researcher);
        });
    }

    public function test_beranda_menampilkan_seluruh_seksi_utama(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Membangun Masa Depan Sains dan Teknologi Indonesia');
        $response->assertSee('Sambutan Rektor');
        $response->assertSee('Visi &amp; Misi Institusi', false);
        $response->assertSee('Program Studi Unggulan');
        $response->assertSee('Fasilitas &amp; Laboratorium', false);
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman Terbaru');
        $response->assertSee('Publikasi &amp; Riset Dosen Terbaru', false);
        $response->assertSee('Login Admin');
    }

    public function test_berita_dan_pengumuman_memiliki_paginasi_dan_halaman_detail_slug(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('ITN Resmikan Pusat Riset Energi Terbarukan')
            ->assertDontSee('Mahasiswa ITN Presentasikan Riset Komputasi Tepi');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Mahasiswa ITN Presentasikan Riset Komputasi Tepi');

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pembukaan Pendaftaran Hibah Penelitian Internal Dosen')
            ->assertDontSee('Pembukaan Lowongan Asisten Laboratorium Teknologi Rekayasa Internet');

        $this->get('/pengumuman?page=2')
            ->assertOk()
            ->assertSee('Pembukaan Lowongan Asisten Laboratorium Teknologi Rekayasa Internet');

        $this->get('/berita/itn-resmikan-pusat-riset-energi-terbarukan-smart-grid')
            ->assertOk()
            ->assertSee('ITN Resmikan Pusat Riset Energi Terbarukan')
            ->assertSee('Admin ITN');

        $this->get('/pengumuman/pendaftaran-hibah-penelitian-internal-dosen-2027')
            ->assertOk()
            ->assertSee('Pembukaan Pendaftaran Hibah Penelitian Internal Dosen');

        $this->get('/berita?kategori=Prestasi')
            ->assertOk()
            ->assertSee('Tim Robotika ITN Raih Medali Emas')
            ->assertDontSee('ITN Resmikan Pusat Riset Energi Terbarukan');

        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_program_studi_dan_fasilitas_tampil(): void
    {
        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Teknik Informatika')
            ->assertSee('Teknologi Rekayasa Internet')
            ->assertSee('Mekatronika &amp; Robotika', false);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Lab. Kecerdasan Buatan &amp; Robotika', false)
            ->assertSee('Pusat Riset Smart Grid &amp; Energi', false)
            ->assertSee('Auditorium &amp; Pusat Inkubasi Inovasi', false);
    }

    public function test_publikasi_dapat_dicari_dan_difilter_berdasarkan_tahun_dan_jenis(): void
    {
        $this->get('/publikasi')
            ->assertOk()
            ->assertSee('Optimasi Jaringan Syaraf Tiruan untuk Deteksi Dini Anomali Jaringan Listrik Cerdas')
            ->assertSee('Menampilkan 5 dari 12 publikasi ditemukan');

        $this->get('/publikasi?q=Hendra')
            ->assertOk()
            ->assertSee('Optimasi Jaringan Syaraf Tiruan untuk Deteksi Dini Anomali Jaringan Listrik Cerdas')
            ->assertSee('Prediksi Beban Listrik Jangka Pendek')
            ->assertDontSee('Arsitektur Komputasi Tepi Hemat Daya');

        $this->get('/publikasi?tahun=2025&jenis=Buku')
            ->assertOk()
            ->assertSee('Rekayasa Sistem Kendali Digital dan Implementasi Mikrokontroler Industri')
            ->assertDontSee('Optimasi Jaringan Syaraf Tiruan untuk Deteksi Dini Anomali Jaringan Listrik Cerdas');

        $this->get('/publikasi?jenis=Riset')
            ->assertOk()
            ->assertSee('Sistem Pemantauan Kualitas Air Berbasis Sensor Multispektral')
            ->assertDontSee('Arsitektur Komputasi Tepi Hemat Daya');

        $this->get('/publikasi?q=kata-kunci-tidak-ada')
            ->assertOk()
            ->assertSee('Publikasi Tidak Ditemukan');

        $this->get('/publikasi?page=2')
            ->assertOk()
            ->assertSee('Sistem Pemantauan Kualitas Air Berbasis Sensor Multispektral');

        $this->get('/publikasi?page=3')
            ->assertOk()
            ->assertSee('Deteksi Intrusi Jaringan Berbasis Learning Automata');

        $this->get('/publikasi?q=dan&page=1')
            ->assertOk()
            ->assertSee('q=dan&amp;page=2', false);
    }

    public function test_detail_publikasi_dan_direktori_peneliti_tampil(): void
    {
        $this->get('/publikasi/optimasi-jaringan-syaraf-tiruan-deteksi-dini-anomali-jaringan-listrik-cerdas')
            ->assertOk()
            ->assertSee('Abstrak')
            ->assertSee('10.1109/ITN.2026.0142')
            ->assertSee('Dr. Eng. Hendra Wijaya, M.T.')
            ->assertSee('0014088203')
            ->assertSee('Buka Tautan DOI');

        $this->get('/publikasi/slug-tidak-ada')->assertNotFound();

        $this->get('/peneliti')
            ->assertOk()
            ->assertSee('Peneliti &amp; Dosen', false)
            ->assertSee('Dr. Eng. Hendra Wijaya, M.T.');

        $this->get('/peneliti?q=Kecerdasan Buatan')
            ->assertOk()
            ->assertSee('Dr. Eng. Hendra Wijaya, M.T.')
            ->assertDontSee('Fajar Nugroho');

        $this->get('/peneliti/1')
            ->assertOk()
            ->assertSee('0014088203')
            ->assertSee('Publikasi &amp; Riset Peneliti', false);

        $this->get('/peneliti/999')->assertNotFound();
    }

    public function test_halaman_login_admin_dan_alias_lama(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Admin');

        $this->get('/admin/login')->assertRedirect('/login');
    }
}
