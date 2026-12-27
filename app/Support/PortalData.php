<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Sumber data dummy sementara untuk seluruh halaman publik.
 * Akan digantikan oleh query Eloquent pada tahap backend (Tugas 9).
 */
class PortalData
{
    protected static ?Collection $postsCache = null;

    protected static ?Collection $studyProgramsCache = null;

    protected static ?Collection $facilitiesCache = null;

    protected static ?Collection $researchersCache = null;

    protected static ?Collection $publicationsCache = null;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function posts(): Collection
    {
        if (static::$postsCache !== null) {
            return static::$postsCache;
        }

        $posts = [
            [
                'id' => 1,
                'title' => 'ITN Resmikan Pusat Riset Energi Terbarukan & Smart Grid Bersama Mitra Industri',
                'slug' => 'itn-resmikan-pusat-riset-energi-terbarukan-smart-grid',
                'type' => 'berita',
                'category' => 'Kampus',
                'excerpt' => 'Fasilitas baru ini menjadi wadah pengujian sistem kelistrikan terpadu bagi mahasiswa pascasarjana dan dosen peneliti.',
                'content' => [
                    'Institut Teknologi Nusantara (ITN) resmi mengoperasikan Pusat Riset Energi Terbarukan dan Smart Grid yang berlokasi di Gedung Riset Terpadu kampus Bandung. Peresmian ditandai dengan penandatanganan kerja sama penelitian bersama tiga mitra industri kelistrikan nasional.',
                    'Fasilitas baru ini dilengkapi simulator mikrogrid, alat pengujian inverter fotovoltaik, serta sistem pemantauan beban waktu nyata yang terhubung ke laboratorium komputasi tepi. Mahasiswa pascasarjana dan dosen peneliti dapat memanfaatkan perangkat tersebut untuk pengujian prototipe dan validasi model.',
                    'Rektor ITN menyampaikan bahwa pusat riset ini menjadi bagian dari komitmen institusi dalam mendukung transisi energi bersih dan memperkuat kolaborasi riset terapan dengan industri. Program kolaborasi pertama akan dimulai pada semester genap tahun akademik 2026/2027.',
                ],
                'thumbnail' => 'images/lab_energy.jpg',
                'published_at' => '2026-12-18',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 2,
                'title' => 'Tim Robotika ITN Raih Medali Emas pada Kompetisi Otomasi ASEAN 2026',
                'slug' => 'tim-robotika-itn-medali-emas-kompetisi-otomasi-asean-2026',
                'type' => 'berita',
                'category' => 'Prestasi',
                'excerpt' => 'Inovasi robot inspeksi pipa berbasis visi komputer berhasil mengungguli 34 tim perguruan tinggi regional.',
                'content' => [
                    'Tim Robotika Institut Teknologi Nusantara berhasil meraih medali emas pada ajang Kompetisi Otomasi ASEAN 2026 yang diikuti 34 tim dari berbagai perguruan tinggi di Asia Tenggara. Tim ITN menampilkan robot inspeksi pipa otonom yang dirancang untuk lingkungan industri berbahaya.',
                    'Robot tersebut menggunakan kamera stereo dan model visi komputer ringan untuk mendeteksi retakan serta korosi pada permukaan pipa. Seluruh algoritma dijalankan pada komputer papan tunggal di dalam badan robot sehingga keputusan navigasi dapat diambil secara waktu nyata.',
                    'Prestasi ini merupakan hasil kerja sama Laboratorium Kecerdasan Buatan & Robotika dengan Program Studi Teknik Elektro dan Mekatronika & Robotika. Tim akan melanjutkan pengembangan prototipe untuk kebutuhan pemeliharaan jaringan perpipaan nasional.',
                ],
                'thumbnail' => 'images/lab_ai.jpg',
                'published_at' => '2026-12-11',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 3,
                'title' => 'Program Studi Teknik Informatika Raih Akreditasi Unggul dari LAM INFOKOM',
                'slug' => 'teknik-informatika-raih-akreditasi-unggul-lam-infokom',
                'type' => 'berita',
                'category' => 'Akademik',
                'excerpt' => 'Capaian ini mencerminkan penguatan kurikulum berbasis proyek, kualitas dosen, serta ekosistem laboratorium yang terus diperbarui.',
                'content' => [
                    'Program Studi Teknik Informatika Institut Teknologi Nusantara resmi memperoleh peringkat akreditasi Unggul dari Lembaga Akreditasi Mandiri Informatika dan Komputer (LAM INFOKOM). Keputusan tersebut ditetapkan setelah proses asesmen lapangan yang menilai kurikulum, sumber daya manusia, serta fasilitas pembelajaran.',
                    'Asesor mencatat kekuatan kurikulum berbasis proyek industri, keterlibatan mahasiswa dalam publikasi ilmiah, dan ketersediaan laboratorium komputasi yang memadai. Program studi juga dinilai aktif menjalin kerja sama dengan mitra teknologi nasional maupun internasional.',
                    'Ketua Program Studi Teknik Informatika menyampaikan bahwa capaian ini menjadi dasar untuk memperluas program magang bersertifikat dan pengembangan mata kuliah pilihan pada bidang kecerdasan buatan, keamanan siber, serta rekayasa perangkat lunak skala besar.',
                ],
                'thumbnail' => 'images/hero_campus.jpg',
                'published_at' => '2026-12-05',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 4,
                'title' => 'ITN Jalin Kerja Sama Riset dengan Industri Semikonduktor Nasional',
                'slug' => 'itn-jalin-kerja-sama-riset-semikonduktor-nasional',
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'excerpt' => 'Kolaborasi difokuskan pada desain pengujian chip untuk aplikasi kendaraan listrik dan sistem energi terdistribusi.',
                'content' => [
                    'Institut Teknologi Nusantara menandatangani nota kesepahaman dengan salah satu perusahaan semikonduktor nasional untuk pengembangan riset desain dan pengujian chip. Kerja sama ini mencakup penggunaan fasilitas laboratorium sistem tertanam ITN serta program magang mahasiswa.',
                    'Fokus awal kolaborasi adalah pengujian keandalan rangkaian terintegrasi untuk kendaraan listrik dan pengendali sistem energi terdistribusi. Peneliti dari Program Studi Teknologi Rekayasa Internet dan Teknik Elektro akan terlibat dalam tim kerja bersama.',
                    'Melalui kemitraan ini, mahasiswa tingkat akhir berkesempatan mengerjakan tugas akhir pada permasalahan nyata industri. ITN juga akan menyelenggarakan kuliah tamu dan lokakarya terbuka mengenai rantai pasok semikonduktor.',
                ],
                'thumbnail' => 'images/lab_iot.jpg',
                'published_at' => '2026-11-27',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 5,
                'title' => 'Mahasiswa ITN Presentasikan Riset Komputasi Tepi di Konferensi Internasional',
                'slug' => 'mahasiswa-itn-presentasikan-riset-komputasi-tepi',
                'type' => 'berita',
                'category' => 'Riset',
                'excerpt' => 'Dua makalah mahasiswa pascasarjana membahas efisiensi energi perangkat IoT dan pemantauan kualitas lingkungan secara waktu nyata.',
                'content' => [
                    'Dua mahasiswa program pascasarjana Institut Teknologi Nusantara mempresentasikan hasil risetnya pada konferensi internasional bidang sistem komputasi tepi dan Internet of Things. Kedua makalah diterima setelah melalui proses telaah sejawat yang ketat.',
                    'Makalah pertama membahas strategi penjadwalan inferensi hemat daya pada perangkat sensor berbasis mikrokontroler. Makalah kedua menguraikan arsitektur pemantauan kualitas udara kota menggunakan jaringan sensor nirkabel dengan transmisi data adaptif.',
                    'Kedua karya tersebut merupakan bagian dari kolaborasi penelitian antara Laboratorium Sistem Tertanam & IoT dan Pusat Riset Smart Grid & Energi. Hasilnya akan diintegrasikan ke dalam modul praktikum mahasiswa pada semester berikutnya.',
                ],
                'thumbnail' => 'images/lab_energy.jpg',
                'published_at' => '2026-11-19',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 6,
                'title' => 'Workshop Penulisan Artikel Ilmiah Bereputasi Internasional untuk Dosen Muda',
                'slug' => 'workshop-penulisan-artikel-ilmiah-dosen-muda',
                'type' => 'berita',
                'category' => 'Akademik',
                'excerpt' => 'Kegiatan ini membahas penyusunan abstrak, pemilihan jurnal sasaran, serta etika publikasi dan manajemen data penelitian.',
                'content' => [
                    'Lembaga Penelitian dan Pengabdian kepada Masyarakat ITN menyelenggarakan workshop penulisan artikel ilmiah bagi dosen muda dan peneliti awal. Kegiatan berlangsung selama dua hari dengan sesi teori dan pendampingan naskah secara langsung.',
                    'Peserta mempelajari cara merumuskan kontribusi penelitian, menyusun abstrak yang tajam, memilih jurnal sasaran yang sesuai, hingga memahami proses telaah sejawat. Sesi khusus juga membahas etika publikasi, integritas data, dan penggunaan alat bantu penulisan secara bertanggung jawab.',
                    'Naskah yang dikembangkan dalam workshop akan mendapat pendampingan lanjutan hingga tahap submisi. Program ini merupakan bagian dari target institusi untuk meningkatkan jumlah publikasi terindeks secara berkelanjutan.',
                ],
                'thumbnail' => 'images/hero_campus.jpg',
                'published_at' => '2026-11-10',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 7,
                'title' => 'Pusat Karier ITN Gelar Rekrutmen Talenta Teknologi Nasional',
                'slug' => 'pusat-karier-itn-rekrutmen-talenta-teknologi-nasional',
                'type' => 'berita',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Lebih dari 30 perusahaan teknologi, manufaktur, dan energi membuka kesempatan magang serta kerja penuh waktu bagi mahasiswa dan lulusan.',
                'content' => [
                    'Pusat Karier Institut Teknologi Nusantara menggelar kegiatan rekrutmen talenta teknologi nasional di Gedung Serbaguna Kampus. Sebanyak 30 perusahaan dari sektor teknologi informasi, manufaktur, energi, dan telekomunikasi berpartisipasi dalam acara tersebut.',
                    'Mahasiswa tingkat akhir dan lulusan dapat mengikuti sesi wawancara langsung, konsultasi karier, serta bedah cv bersama praktisi sumber daya manusia. Beberapa perusahaan juga membuka program magang bersertifikat yang terhubung dengan proyek akhir mahasiswa.',
                    'Pusat Karier ITN akan mengikuti kegiatan ini dengan penyelenggaraan lokakarya kesiapan kerja dan pencocokan profil lulusan dengan kebutuhan industri mitra.',
                ],
                'thumbnail' => 'images/lab_ai.jpg',
                'published_at' => '2026-10-29',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 8,
                'title' => 'Laboratorium Sistem Tertanam ITN Perbarui Perangkat Uji Sensor Industri',
                'slug' => 'laboratorium-sistem-tertanam-perbarui-perangkat-uji',
                'type' => 'berita',
                'category' => 'Fasilitas',
                'excerpt' => 'Pembaruan mencakup rig pengujian lingkungan terkendali dan perangkat akuisisi data beresolusi tinggi untuk praktikum serta riset.',
                'content' => [
                    'Laboratorium Sistem Tertanam & IoT Institut Teknologi Nusantara memperbarui perangkat pengujian sensor industri. Pembaruan meliputi rig pengujian lingkungan terkendali, sistem akuisisi data beresolusi tinggi, serta stasiun kalibrasi sensor.',
                    'Perangkat baru memungkinkan mahasiswa menguji keandalan sensor pada variasi suhu, kelembapan, dan getaran sesuai standar industri. Selain untuk praktikum, fasilitas ini digunakan peneliti untuk memvalidasi prototipe sistem pemantauan kondisi mesin.',
                    'Laboratorium tetap membuka jadwal penggunaan bagi mahasiswa tugas akhir dan dosen yang membutuhkan dukungan pengujian eksperimental. Panduan peminjaman tersedia melalui bagian akademik fakultas.',
                ],
                'thumbnail' => 'images/lab_iot.jpg',
                'published_at' => '2026-10-15',
                'author' => 'Humas ITN',
            ],
            [
                'id' => 9,
                'title' => 'Pembukaan Pendaftaran Hibah Penelitian Internal Dosen Tahun Anggaran 2027',
                'slug' => 'pendaftaran-hibah-penelitian-internal-dosen-2027',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'excerpt' => 'Pendaftaran proposal hibah penelitian internal dibuka hingga 31 Januari 2027 melalui sistem informasi penelitian ITN.',
                'content' => [
                    'Lembaga Penelitian dan Pengabdian kepada Masyarakat ITN membuka pendaftaran hibah penelitian internal bagi dosen tetap untuk tahun anggaran 2027. Proposal dapat diajukan oleh dosen secara individu atau dalam kelompok riset lintas program studi.',
                    'Pendaftaran dibuka mulai 22 Desember 2026 hingga 31 Januari 2027 melalui sistem informasi penelitian ITN. Panduan lengkap, format proposal, dan ketentuan luaran dapat diunduh pada portal tersebut.',
                    'Proposal akan dievaluasi oleh tim reviewer internal berdasarkan kebaruan, kelayakan metodologi, serta potensi luaran publikasi dan hilirisasi. Pengumuman penerima dana dijadwalkan pada bulan Maret 2027.',
                ],
                'thumbnail' => 'images/lab_energy.jpg',
                'published_at' => '2026-12-22',
                'author' => 'LPPM ITN',
            ],
            [
                'id' => 10,
                'title' => 'Jadwal Seleksi Masuk Jalur Prestasi Sains & Teknologi Gelombang I',
                'slug' => 'jadwal-seleksi-masuk-jalur-prestasi-sains-teknologi',
                'type' => 'pengumuman',
                'category' => 'Admisi',
                'excerpt' => 'Seleksi gelombang pertama diselenggarakan pada 17–19 Januari 2027 bagi pendaftar yang lolos verifikasi dokumen.',
                'content' => [
                    'Panitia Admisi ITN mengumumkan jadwal seleksi masuk Jalur Prestasi Sains & Teknologi Gelombang I. Seleksi akan dilaksanakan pada 17–19 Januari 2027 di kampus ITN Bandung.',
                    'Peserta yang lolos verifikasi dokumen wajib mengikuti tes potensi akademik dan wawancara minat bidang studi. Kartu peserta dapat diunduh mulai 10 Januari 2027 melalui akun pendaftaran masing-masing.',
                    'Peserta diimbau membawa kartu identitas asli dan kartu peserta saat hadir di lokasi seleksi. Informasi lebih lanjut dapat diperoleh melalui bagian admisi pada jam kerja.',
                ],
                'thumbnail' => 'images/hero_campus.jpg',
                'published_at' => '2026-12-15',
                'author' => 'Panitia Admisi',
            ],
            [
                'id' => 11,
                'title' => 'Pembaruan Akses Basis Data Jurnal IEEE Xplore & ScienceDirect',
                'slug' => 'pembaruan-akses-basis-data-jurnal-ieee-sciencedirect',
                'type' => 'pengumuman',
                'category' => 'Perpustakaan',
                'excerpt' => 'Akses basis data diperbarui dengan autentikasi tunggal melalui akun kampus untuk mendukung kegiatan riset dan pembelajaran.',
                'content' => [
                    'Perpustakaan Pusat ITN mengumumkan pembaruan akses basis data jurnal IEEE Xplore dan ScienceDirect bagi seluruh mahasiswa, dosen, dan tenaga kependidikan. Akses kini menggunakan autentikasi tunggal akun kampus.',
                    'Pengguna dapat mengakses koleksi jurnal dari dalam jaringan kampus maupun melalui akses jarak jauh dengan masuk menggunakan surel institusi. Sesi asistensi penggunaan basis data akan dilaksanakan setiap hari Rabu di ruang literasi informasi.',
                    'Bagi pengguna yang mengalami kendala autentikasi, silakan menghubungi layanan Perpustakaan melalui surel perpustakaan@itn.ac.id atau datang langsung ke meja layanan.',
                ],
                'thumbnail' => 'images/lab_ai.jpg',
                'published_at' => '2026-12-08',
                'author' => 'Perpustakaan ITN',
            ],
            [
                'id' => 12,
                'title' => 'Kalender Akademik Semester Genap Tahun Akademik 2026/2027',
                'slug' => 'kalender-akademik-semester-genap-2026-2027',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'excerpt' => 'Perkuliahan semester genap dimulai pada 16 Februari 2027 dengan masa pengisian rencana studi pada 1–12 Februari 2027.',
                'content' => [
                    'Bagian Akademik ITN menerbitkan kalender akademik semester genap tahun akademik 2026/2027. Pengisian rencana studi dilakukan pada 1–12 Februari 2027 melalui sistem informasi akademik.',
                    'Perkuliahan dimulai pada 16 Februari 2027 dan berlangsung selama 16 pekan termasuk pekan ujian tengah dan akhir semester. Masa ujian akhir semester dijadwalkan pada 21 Juni hingga 3 Juli 2027.',
                    'Mahasiswa diimbau memperhatikan tenggat pembayaran administrasi dan pengisian rencana studi agar tidak mengalami kendala validasi mata kuliah. Salinan kalender akademik dapat diunduh pada situs resmi ITN.',
                ],
                'thumbnail' => 'images/hero_campus.jpg',
                'published_at' => '2026-12-01',
                'author' => 'Bagian Akademik',
            ],
            [
                'id' => 13,
                'title' => 'Pembukaan Lowongan Asisten Laboratorium Teknologi Rekayasa Internet',
                'slug' => 'lowongan-asisten-laboratorium-teknologi-rekayasa-internet',
                'type' => 'pengumuman',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Mahasiswa aktif semester 4 ke atas dipersilakan mendaftar sebagai asisten praktikum jaringan dan komputasi awan.',
                'content' => [
                    'Laboratorium Teknologi Rekayasa Internet membuka lowongan asisten praktikum untuk mata kuliah jaringan komputer, komputasi awan, dan keamanan infrastruktur. Lowongan terbuka bagi mahasiswa aktif semester 4 ke atas dengan latar belakang program studi terkait.',
                    'Tugas asisten meliputi pendampingan praktikum, penyiapan lingkungan virtual laboratorium, serta membantu pemeliharaan perangkat jaringan. Pendaftaran dibuka hingga 15 Januari 2027 melalui formulir daring yang tersedia di papan pengumuman fakultas.',
                    'Kandidat terpilih akan mengikuti pelatihan singkat sebelum semester genap dimulai dan memperoleh sertifikat serta insentif kegiatan. Informasi lebih lanjut dapat ditanyakan kepada koordinator laboratorium.',
                ],
                'thumbnail' => 'images/lab_iot.jpg',
                'published_at' => '2026-11-24',
                'author' => 'Fakultas Vokasi Teknologi',
            ],
        ];

        $posts = collect($posts)->map(function (array $post): array {
            $date = Carbon::parse($post['published_at'])->locale('id');
            $post['published_date'] = $date->translatedFormat('j F Y');
            $post['published_date_short'] = $date->translatedFormat('j M Y');
            $post['published_date_month'] = $date->translatedFormat('j M Y');

            return $post;
        })->sortByDesc('published_at')->values();

        return static::$postsCache = $posts;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function postsByType(string $type): Collection
    {
        return static::posts()->where('type', $type)->values();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findPost(string $slug): ?array
    {
        return static::posts()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function studyPrograms(): Collection
    {
        if (static::$studyProgramsCache !== null) {
            return static::$studyProgramsCache;
        }

        $programs = [
            [
                'id' => 1,
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'faculty' => 'Fakultas Teknologi Informasi',
                'duration' => '8 Semester',
                'credits' => 144,
                'description' => 'Fokus pada kecerdasan buatan, rekayasa perangkat lunak skala besar, dan keamanan siber.',
                'highlights' => ['Kecerdasan Buatan', 'Rekayasa Perangkat Lunak', 'Keamanan Siber'],
            ],
            [
                'id' => 2,
                'name' => 'Teknik Elektro',
                'slug' => 'teknik-elektro',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'faculty' => 'Fakultas Teknik Elektro',
                'duration' => '8 Semester',
                'credits' => 144,
                'description' => 'Pendalaman sistem tenaga listrik cerdas, elektronika daya, dan sistem kendali otomasi.',
                'highlights' => ['Sistem Tenaga Cerdas', 'Elektronika Daya', 'Kendali Otomasi'],
            ],
            [
                'id' => 3,
                'name' => 'Teknologi Rekayasa Internet',
                'slug' => 'teknologi-rekayasa-internet',
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'faculty' => 'Fakultas Vokasi Teknologi',
                'duration' => '8 Semester',
                'credits' => 144,
                'description' => 'Program sarjana terapan untuk infrastruktur jaringan cloud, IoT industri, dan komputasi tepi.',
                'highlights' => ['Jaringan Cloud', 'IoT Industri', 'Komputasi Tepi'],
            ],
            [
                'id' => 4,
                'name' => 'Teknik Mesin & Material',
                'slug' => 'teknik-mesin-material',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'faculty' => 'Fakultas Teknologi Industri',
                'duration' => '8 Semester',
                'credits' => 145,
                'description' => 'Inovasi manufaktur presisi, konversi energi terbarukan, dan rekayasa material komposit.',
                'highlights' => ['Manufaktur Presisi', 'Energi Terbarukan', 'Material Komposit'],
            ],
            [
                'id' => 5,
                'name' => 'Sains Data & Analitika',
                'slug' => 'sains-data-analitika',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'faculty' => 'Fakultas Teknologi Informasi',
                'duration' => '8 Semester',
                'credits' => 144,
                'description' => 'Pemodelan statistik komputasional, machine learning, dan rekayasa data berskala besar.',
                'highlights' => ['Machine Learning', 'Pemodelan Statistik', 'Rekayasa Data'],
            ],
            [
                'id' => 6,
                'name' => 'Mekatronika & Robotika',
                'slug' => 'mekatronika-robotika',
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'faculty' => 'Fakultas Vokasi Teknologi',
                'duration' => '8 Semester',
                'credits' => 144,
                'description' => 'Integrasi sistem mekanik, aktuator presisi, dan kendali robotika otonom terapan.',
                'highlights' => ['Sistem Mekanik', 'Aktuator Presisi', 'Robotika Otonom'],
            ],
        ];

        return static::$studyProgramsCache = collect($programs);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function facilities(): Collection
    {
        if (static::$facilitiesCache !== null) {
            return static::$facilitiesCache;
        }

        $facilities = [
            [
                'id' => 1,
                'name' => 'Lab. Kecerdasan Buatan & Robotika',
                'slug' => 'lab-kecerdasan-buatan-robotika',
                'category' => 'Laboratorium Riset',
                'description' => 'Dilengkapi klaster komputasi GPU dan lengan robotik kolaboratif untuk riset otomasi.',
                'image' => 'images/lab_ai.jpg',
                'location' => 'Gedung Riset Terpadu, Lantai 3',
                'highlights' => ['Klaster komputasi GPU 8 node', 'Lengan robotik kolaboratif', 'Area pengujian visi komputer'],
            ],
            [
                'id' => 2,
                'name' => 'Pusat Riset Smart Grid & Energi',
                'slug' => 'pusat-riset-smart-grid-energi',
                'category' => 'Pusat Riset',
                'description' => 'Simulator mikrogrid dan pengujian inverter surya untuk transisi energi bersih nasional.',
                'image' => 'images/lab_energy.jpg',
                'location' => 'Gedung Riset Terpadu, Lantai 1',
                'highlights' => ['Simulator mikrogrid', 'Pengujian inverter fotovoltaik', 'Pemantauan beban waktu nyata'],
            ],
            [
                'id' => 3,
                'name' => 'Lab. Sistem Tertanam & IoT',
                'slug' => 'lab-sistem-tertanam-iot',
                'category' => 'Laboratorium Riset',
                'description' => 'Fasilitas perancangan PCB, pengujian sensor industri, dan prototipe perangkat nirkabel.',
                'image' => 'images/lab_iot.jpg',
                'location' => 'Gedung Fakultas Teknologi Informasi, Lantai 2',
                'highlights' => ['Perancangan PCB cepat', 'Rig pengujian sensor industri', 'Prototipe perangkat nirkabel'],
            ],
            [
                'id' => 4,
                'name' => 'Perpustakaan Digital & Pusat Data',
                'slug' => 'perpustakaan-digital-pusat-data',
                'category' => 'Fasilitas Akademik',
                'description' => 'Ruang baca kolaboratif dan pusat data kampus dengan akses ke basis data jurnal ilmiah nasional dan internasional.',
                'image' => 'images/hero_campus.jpg',
                'location' => 'Gedung Perpustakaan Pusat',
                'highlights' => ['Akses IEEE Xplore & ScienceDirect', 'Ruang diskusi kelompok', 'Repositori tugas akhir digital'],
            ],
            [
                'id' => 5,
                'name' => 'Fablab & Manufaktur Presisi',
                'slug' => 'fablab-manufaktur-presisi',
                'category' => 'Workshop Rekayasa',
                'description' => 'Workshop rekayasa dengan mesin CNC, printer 3D industri, dan area perakitan prototipe untuk praktikum serta riset terapan.',
                'image' => 'images/lab_ai.jpg',
                'location' => 'Gedung Fakultas Teknologi Industri',
                'highlights' => ['Printer 3D multimaterial', 'Mesin CNC skala laboratorium', 'Meja perakitan elektronik'],
            ],
            [
                'id' => 6,
                'name' => 'Auditorium & Pusat Inkubasi Inovasi',
                'slug' => 'auditorium-pusat-inkubasi-inovasi',
                'category' => 'Fasilitas Kampus',
                'description' => 'Auditorium berkapasitas 400 kursi serta ruang inkubasi startup teknologi untuk seminar ilmiah, kuliah tamu, dan presentasi produk riset.',
                'image' => 'images/hero_campus.jpg',
                'location' => 'Gedung Serbaguna Kampus',
                'highlights' => ['Kapasitas 400 kursi', 'Ruang inkubasi startup', 'Studio siaran kuliah umum'],
            ],
        ];

        return static::$facilitiesCache = collect($facilities);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function researchers(): Collection
    {
        if (static::$researchersCache !== null) {
            return static::$researchersCache;
        }

        $researchers = [
            [
                'id' => 1,
                'name' => 'Dr. Eng. Hendra Wijaya, M.T.',
                'nidn' => '0014088203',
                'study_program_id' => 2,
                'study_program' => 'Teknik Elektro',
                'faculty' => 'Fakultas Teknik Elektro',
                'position' => 'Lektor Kepala',
                'expertise' => 'Sistem Tenaga Listrik Cerdas, Kecerdasan Buatan Terapan, dan Elektronika Daya',
                'email' => 'hendra.wijaya@itn.ac.id',
                'photo' => 'images/researcher_avatar.jpg',
                'initials' => 'HW',
                'bio' => 'Dr. Eng. Hendra Wijaya, M.T. merupakan peneliti senior di bidang sistem tenaga listrik cerdas dan penerapan kecerdasan buatan untuk pemantauan infrastruktur kelistrikan. Ia memimpin beberapa proyek riset kolaboratif bersama industri energi nasional serta aktif membimbing mahasiswa pascasarjana.',
            ],
            [
                'id' => 2,
                'name' => 'Dr. Ratna Sari Dewi, S.T., M.Kom.',
                'nidn' => '0021098502',
                'study_program_id' => 1,
                'study_program' => 'Teknik Informatika',
                'faculty' => 'Fakultas Teknologi Informasi',
                'position' => 'Lektor',
                'expertise' => 'Komputasi Tepi, Jaringan Sensor Nirkabel, dan Sistem IoT',
                'email' => 'ratna.sari@itn.ac.id',
                'photo' => null,
                'initials' => 'RS',
                'bio' => 'Dr. Ratna Sari Dewi, S.T., M.Kom. berfokus pada arsitektur komputasi tepi hemat daya dan jaringan sensor nirkabel untuk pemantauan lingkungan perkotaan. Selain meneliti, ia mengajar mata kuliah sistem terdistribusi dan Internet of Things.',
            ],
            [
                'id' => 3,
                'name' => 'Prof. Ir. Agus Setiawan, Ph.D.',
                'nidn' => '0008057001',
                'study_program_id' => 6,
                'study_program' => 'Mekatronika & Robotika',
                'faculty' => 'Fakultas Vokasi Teknologi',
                'position' => 'Guru Besar',
                'expertise' => 'Sistem Kendali Digital, Mikrokontroler Industri, dan Otomasi',
                'email' => 'agus.setiawan@itn.ac.id',
                'photo' => null,
                'initials' => 'AS',
                'bio' => 'Prof. Ir. Agus Setiawan, Ph.D. memiliki pengalaman panjang dalam pengembangan sistem kendali digital dan otomasi industri berbasis mikrokontroler. Ia aktif menulis buku ajar rekayasa kendali serta mendampingi program kerja sama laboratorium dengan mitra manufaktur.',
            ],
            [
                'id' => 4,
                'name' => 'Dr. Dimas Pratama, S.T., M.T.',
                'nidn' => '0015118803',
                'study_program_id' => 4,
                'study_program' => 'Teknik Mesin & Material',
                'faculty' => 'Fakultas Teknologi Industri',
                'position' => 'Lektor',
                'expertise' => 'Material Komposit, Energi Terbarukan, dan Manufaktur Presisi',
                'email' => 'dimas.pratama@itn.ac.id',
                'photo' => null,
                'initials' => 'DP',
                'bio' => 'Dr. Dimas Pratama, S.T., M.T. meneliti karakterisasi material komposit serat alam dan pemanfaatannya untuk komponen energi terbarukan. Fokus risetnya mencakup metode manufaktur presisi dan pengujian mekanik material ringan.',
            ],
            [
                'id' => 5,
                'name' => 'Nadia Kusuma, S.Kom., M.Cs.',
                'nidn' => '0030129102',
                'study_program_id' => 1,
                'study_program' => 'Teknik Informatika',
                'faculty' => 'Fakultas Teknologi Informasi',
                'position' => 'Asisten Ahli',
                'expertise' => 'Keamanan Siber, Kriptografi Terapan, dan Jaringan Sensor Industri',
                'email' => 'nadia.kusuma@itn.ac.id',
                'photo' => null,
                'initials' => 'NK',
                'bio' => 'Nadia Kusuma, S.Kom., M.Cs. mengembangkan protokol keamanan ringan untuk perangkat terbatas sumber daya dan infrastruktur industri. Ia juga terlibat dalam pengembangan laboratorium keamanan siber di Fakultas Teknologi Informasi.',
            ],
            [
                'id' => 6,
                'name' => 'Dr. Anisa Rahmawati, S.T., M.T.',
                'nidn' => '0022058904',
                'study_program_id' => 5,
                'study_program' => 'Sains Data & Analitika',
                'faculty' => 'Fakultas Teknologi Informasi',
                'position' => 'Lektor',
                'expertise' => 'Machine Learning, Pemodelan Statistik Komputasional, dan Analitika Data Besar',
                'email' => 'anisa.rahmawati@itn.ac.id',
                'photo' => null,
                'initials' => 'AR',
                'bio' => 'Dr. Anisa Rahmawati, S.T., M.T. berfokus pada pengembangan model pembelajaran mesin yang efisien untuk pertanian presisi dan analitika citra. Penelitiannya menekankan keterjelasan model serta penerapan pada data berskala besar.',
            ],
            [
                'id' => 7,
                'name' => 'Fajar Nugroho, S.Tr.Kom., M.T.',
                'nidn' => '0031129005',
                'study_program_id' => 3,
                'study_program' => 'Teknologi Rekayasa Internet',
                'faculty' => 'Fakultas Vokasi Teknologi',
                'position' => 'Asisten Ahli',
                'expertise' => 'Jaringan Cloud, Infrastruktur IoT Industri, dan Komputasi Tepi',
                'email' => 'fajar.nugroho@itn.ac.id',
                'photo' => null,
                'initials' => 'FN',
                'bio' => 'Fajar Nugroho, S.Tr.Kom., M.T. mengajar dan meneliti pada bidang infrastruktur jaringan cloud serta integrasi perangkat IoT industri. Ia aktif mengembangkan modul praktikum berbasis lingkungan virtual laboratorium.',
            ],
            [
                'id' => 8,
                'name' => 'Dr. Sinta Maharani, S.Si., M.Sc.',
                'nidn' => '0019068706',
                'study_program_id' => 2,
                'study_program' => 'Teknik Elektro',
                'faculty' => 'Fakultas Teknik Elektro',
                'position' => 'Lektor',
                'expertise' => 'Sistem Kendali Cerdas, Pemrosesan Sinyal Digital, dan Elektronika Biomedis',
                'email' => 'sinta.maharani@itn.ac.id',
                'photo' => null,
                'initials' => 'SM',
                'bio' => 'Dr. Sinta Maharani, S.Si., M.Sc. meneliti metode pemrosesan sinyal digital untuk sistem kendali cerdas dan perangkat elektronika biomedis. Ia terlibat dalam pengembangan praktikum sinyal dan sistem serta pembinaan tim riset mahasiswa.',
            ],
        ];

        return static::$researchersCache = collect($researchers);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findResearcher(int $id): ?array
    {
        return static::researchers()->firstWhere('id', $id);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function publications(): Collection
    {
        if (static::$publicationsCache !== null) {
            return static::$publicationsCache;
        }

        $publications = [
            [
                'id' => 1,
                'researcher_id' => 1,
                'title' => 'Optimasi Jaringan Syaraf Tiruan untuk Deteksi Dini Anomali Jaringan Listrik Cerdas',
                'slug' => 'optimasi-jaringan-syaraf-tiruan-deteksi-dini-anomali-jaringan-listrik-cerdas',
                'type' => 'Jurnal',
                'year' => 2026,
                'venue' => 'IEEE Transactions on Smart Grid',
                'publisher' => 'IEEE Power & Energy Society',
                'identifier' => 'DOI: 10.1109/ITN.2026.0142',
                'doi_url' => 'https://doi.org/10.1109/ITN.2026.0142',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Keandalan jaringan listrik cerdas (smart grid) sangat bergantung pada kemampuan sistem untuk mendeteksi anomali beban dan gangguan harmonisa secara dini. Penelitian ini mengusulkan arsitektur Jaringan Syaraf Tiruan konvolusional ringan yang dioptimalkan dengan teknik pemangkasan bobot adaptif agar dapat dijalankan langsung pada perangkat tepi di gardu induk distribusi.',
                    'Pengujian menggunakan data telemetri waktu nyata dari tiga jaringan mikro skala laboratorium di Institut Teknologi Nusantara menunjukkan akurasi deteksi sebesar 98,4% dengan latensi inferensi di bawah 12 milidetik, sehingga menurunkan kebutuhan lebar pita transmisi sebesar 42% dibandingkan pendekatan pemrosesan awan terpusat.',
                ],
                'keywords' => ['Smart Grid', 'Jaringan Syaraf Tiruan', 'Deteksi Anomali', 'Komputasi Tepi'],
            ],
            [
                'id' => 2,
                'researcher_id' => 2,
                'title' => 'Arsitektur Komputasi Tepi Hemat Daya untuk Pemantauan Kualitas Udara Perkotaan',
                'slug' => 'arsitektur-komputasi-tepi-hemat-daya-pemantauan-kualitas-udara',
                'type' => 'Prosiding',
                'year' => 2025,
                'venue' => 'International Conference on IoT Systems (ICIS)',
                'publisher' => 'ICIS Technical Program Committee',
                'identifier' => 'DOI: 10.1145/ITN.2025.8831',
                'doi_url' => 'https://doi.org/10.1145/ITN.2025.8831',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Pemantauan kualitas udara perkotaan secara berkelanjutan membutuhkan jaringan sensor yang hemat daya dan mampu mengirimkan data secara andal. Makalah ini menyajikan arsitektur komputasi tepi bertingkat yang membagi tugas agregasi data dan deteksi ambang batas antara node sensor dan gateway lokal.',
                    'Eksperimen pada 24 node sensor selama delapan pekan menunjukkan penurunan konsumsi daya transmisi hingga 37% dengan tetap mempertahankan akurasi rata-rata pengukuran partikulat di atas 95%. Mekanisme penjadwalan adaptif yang diusulkan juga memperpanjang masa operasi baterai node lapangan.',
                ],
                'keywords' => ['Komputasi Tepi', 'Kualitas Udara', 'Jaringan Sensor', 'Hemat Daya'],
            ],
            [
                'id' => 3,
                'researcher_id' => 3,
                'title' => 'Rekayasa Sistem Kendali Digital dan Implementasi Mikrokontroler Industri',
                'slug' => 'rekayasa-sistem-kendali-digital-mikrokontroler-industri',
                'type' => 'Buku',
                'year' => 2025,
                'venue' => 'Penerbit ITN Press',
                'publisher' => 'ITN Press',
                'identifier' => 'ISBN: 978-623-8910-44-2',
                'doi_url' => 'https://press.itn.ac.id/katalog/rekayasa-sistem-kendali-digital',
                'link_label' => 'Buka Katalog Buku',
                'abstract' => [
                    'Buku ajar ini membahas perancangan sistem kendali digital mulai dari pemodelan diskret, analisis kestabilan, hingga implementasi pada mikrokontroler industri. Materi disusun dengan pendekatan praktis yang menghubungkan teori kendali klasik dengan kebutuhan otomasi manufaktur saat ini.',
                    'Setiap bab dilengkapi contoh perancangan, diagram blok, dan studi kasus pengendalian motor serta proses termal. Buku ini ditujukan bagi mahasiswa program sarjana terapan, dosen pengampu mata kuliah kendali, dan praktisi yang mengembangkan sistem otomasi berbasis mikrokontroler.',
                ],
                'keywords' => ['Sistem Kendali Digital', 'Mikrokontroler', 'Otomasi Industri', 'Buku Ajar'],
            ],
            [
                'id' => 4,
                'researcher_id' => 4,
                'title' => 'Analisis Ketahanan Material Komposit Serat Alam untuk Komponen Turbin Angin Skala Mikro',
                'slug' => 'analisis-ketahanan-material-komposit-serat-alam-turbin-angin',
                'type' => 'Jurnal',
                'year' => 2024,
                'venue' => 'Journal of Cleaner Engineering & Technology',
                'publisher' => 'Cleaner Engineering Press',
                'identifier' => 'DOI: 10.1016/ITN.2024.3091',
                'doi_url' => 'https://doi.org/10.1016/ITN.2024.3091',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Kebutuhan komponen turbin angin skala mikro mendorong pencarian material alternatif yang ringan, murah, dan berkelanjutan. Penelitian ini mengevaluasi ketahanan mekanik komposit serat alam dengan matriks polimer daur ulang pada kondisi beban siklik dan paparan kelembapan.',
                    'Hasil pengujian menunjukkan bahwa perlakuan alkali pada serat meningkatkan kekuatan tarik sebesar 18% dan memperpanjang umur lelah relatif terhadap spesimen tanpa perlakuan. Analisis mikrostruktur mengonfirmasi perbaikan ikatan antarmuka serat dan matriks sebagai faktor utama peningkatan ketahanan material.',
                ],
                'keywords' => ['Komposit Serat Alam', 'Turbin Angin', 'Ketahanan Material', 'Material Berkelanjutan'],
            ],
            [
                'id' => 5,
                'researcher_id' => 5,
                'title' => 'Protokol Autentikasi Ringan Berbasis Kriptografi Kurva Eliptik untuk Jaringan Sensor Industri',
                'slug' => 'protokol-autentikasi-ringan-kriptografi-kurva-eliptik-sensor-industri',
                'type' => 'Prosiding',
                'year' => 2023,
                'venue' => 'Symposium on Cyber-Physical Security',
                'publisher' => 'Cyber-Physical Security Society',
                'identifier' => 'DOI: 10.1109/ITN.2023.7712',
                'doi_url' => 'https://doi.org/10.1109/ITN.2023.7712',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Perangkat sensor industri umumnya memiliki keterbatasan memori dan daya komputasi sehingga sulit menjalankan protokol keamanan konvensional. Penelitian ini merancang protokol autentikasi ringan berbasis kriptografi kurva eliptik yang memanfaatkan operasi kurva terbatas dan nonce sementara.',
                    'Analisis keamanan menunjukkan protokol tahan terhadap serangan pemutaran ulang dan penyadapan pasif, sementara pengujian pada mikrokontroler kelas rendah menunjukkan waktu autentikasi di bawah 35 milidetik dengan konsumsi memori kurang dari 4 kilobita.',
                ],
                'keywords' => ['Kriptografi Kurva Eliptik', 'Autentikasi Ringan', 'Keamanan Siber', 'Jaringan Sensor Industri'],
            ],
            [
                'id' => 6,
                'researcher_id' => 1,
                'title' => 'Prediksi Beban Listrik Jangka Pendek Menggunakan Model Hibrida Transformer dan Data Meteorologi',
                'slug' => 'prediksi-beban-listrik-jangka-pendek-model-hibrida-transformer',
                'type' => 'Jurnal',
                'year' => 2026,
                'venue' => 'Jurnal Nasional Teknologi & Sistem',
                'publisher' => 'Asosiasi Riset Teknologi Indonesia',
                'identifier' => 'DOI: 10.1109/ITN.2026.0201',
                'doi_url' => 'https://doi.org/10.1109/ITN.2026.0201',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Prediksi beban listrik jangka pendek berperan penting dalam penjadwalan pembangkit dan pengelolaan cadangan daya. Penelitian ini menggabungkan arsitektur Transformer dengan variabel meteorologi lokal seperti suhu, kelembapan, dan radiasi matahari untuk meningkatkan akurasi ramalan.',
                    'Evaluasi pada data historis jaringan distribusi menunjukkan penurunan kesalahan rata-rata absolut persentase sebesar 14% dibandingkan model deret waktu konvensional. Model hibrida juga mampu menangkap pola beban pada hari libur dan lonjakan beban musiman.',
                ],
                'keywords' => ['Prediksi Beban', 'Transformer', 'Data Meteorologi', 'Jaringan Distribusi'],
            ],
            [
                'id' => 7,
                'researcher_id' => 2,
                'title' => 'Sistem Pemantauan Kualitas Air Berbasis Sensor Multispektral dan Komputasi Tepi',
                'slug' => 'sistem-pemantauan-kualitas-air-sensor-multispektral-komputasi-tepi',
                'type' => 'Paten/Riset',
                'year' => 2025,
                'venue' => 'Paten Terdaftar DJKI',
                'publisher' => 'Direktorat Jenderal Kekayaan Intelektual',
                'identifier' => 'No. Paten: P00202501234',
                'doi_url' => null,
                'link_label' => null,
                'abstract' => [
                    'Invensi ini berupa sistem pemantauan kualitas air sungai dan waduk yang memanfaatkan sensor multispektral serta unit komputasi tepi untuk memperkirakan parameter kekeruhan dan kandungan alga secara cepat. Sistem dirancang modular dengan pelampung berdaya rendah dan transmisi data nirkabel.',
                    'Pengujian lapangan menunjukkan korelasi tinggi antara hasil estimasi sensor dan pengukuran laboratorium, dengan waktu tanggap di bawah satu menit. Sistem telah didaftarkan sebagai paten dan sedang dikembangkan untuk produksi skala terbatas bersama mitra pemerintah daerah.',
                ],
                'keywords' => ['Kualitas Air', 'Sensor Multispektral', 'Komputasi Tepi', 'Paten'],
            ],
            [
                'id' => 8,
                'researcher_id' => 3,
                'title' => 'Fundamental Sistem Tertanam dan Pemrograman Mikrokontroler Modern',
                'slug' => 'fundamental-sistem-tertanam-pemrograman-mikrokontroler-modern',
                'type' => 'Buku',
                'year' => 2024,
                'venue' => 'Penerbit ITN Press',
                'publisher' => 'ITN Press',
                'identifier' => 'ISBN: 978-623-8910-31-2',
                'doi_url' => 'https://press.itn.ac.id/katalog/fundamental-sistem-tertanam',
                'link_label' => 'Buka Katalog Buku',
                'abstract' => [
                    'Buku ini membahas konsep dasar sistem tertanam mulai dari arsitektur mikrokontroler, pemrograman tingkat register, pengelolaan interupsi, hingga komunikasi antarkomponen melalui protokol I2C, SPI, dan UART. Pendekatan pembelajaran menekankan pemahaman mendalam disertai proyek bertahap.',
                    'Pembaca diajak membangun beberapa proyek praktis seperti akuisisi data sensor, kendali motor, dan komunikasi nirkabel. Buku ini cocok sebagai referensi mata kuliah sistem tertanam bagi mahasiswa vokasi dan sarjana teknik.',
                ],
                'keywords' => ['Sistem Tertanam', 'Mikrokontroler', 'Pemrograman', 'Buku Ajar'],
            ],
            [
                'id' => 9,
                'researcher_id' => 4,
                'title' => 'Optimasi Topologi Filamen Komposit untuk Struktur Ringan Kedirgantaraan',
                'slug' => 'optimasi-topologi-filamen-komposit-struktur-ringan-kedirgantaraan',
                'type' => 'Prosiding',
                'year' => 2024,
                'venue' => 'International Conference on Advanced Materials',
                'publisher' => 'Advanced Materials Society',
                'identifier' => 'DOI: 10.4028/ITN.2024.1108',
                'doi_url' => 'https://doi.org/10.4028/ITN.2024.1108',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Struktur ringan kedirgantaraan menuntut kombinasi kekakuan tinggi dan bobot minimal. Studi ini mengoptimalkan orientasi filamen komposit menggunakan algoritma optimasi topologi yang dimodifikasi untuk mempertimbangkan anisolropi material.',
                    'Hasil simulasi dan pengujian prototipe menunjukkan penurunan massa struktur sebesar 22% tanpa mengurangi batas beban tekuk yang disyaratkan. Metode yang diusulkan dapat diterapkan pada perancangan panel dan rangka komponen tanpa awak.',
                ],
                'keywords' => ['Optimasi Topologi', 'Komposit', 'Struktur Ringan', 'Kedirgantaraan'],
            ],
            [
                'id' => 10,
                'researcher_id' => 5,
                'title' => 'Deteksi Intrusi Jaringan Berbasis Learning Automata pada Infrastruktur SCADA',
                'slug' => 'deteksi-intrusi-jaringan-learning-automata-infrastruktur-scada',
                'type' => 'Jurnal',
                'year' => 2023,
                'venue' => 'Journal of Information Security & Applications',
                'publisher' => 'Elsevier Security Publishing',
                'identifier' => 'DOI: 10.1016/ITN.2023.5520',
                'doi_url' => 'https://doi.org/10.1016/ITN.2023.5520',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Infrastruktur SCADA menghadapi tantangan keamanan yang kompleks karena perangkat lama dan protokol komunikasi yang terbatas. Penelitian ini mengembangkan metode deteksi intrusi adaptif menggunakan learning automata untuk memantau pola trafik pada jaringan industri.',
                    'Model yang diusulkan mampu menyesuaikan diri terhadap perubahan pola trafik normal dan mencapai tingkat positif palsu di bawah 2,1% pada dataset uji laboratorium. Pendekatan ini ringan secara komputasi sehingga dapat diterapkan pada perangkat pemantau di lapangan.',
                ],
                'keywords' => ['Deteksi Intrusi', 'Learning Automata', 'SCADA', 'Keamanan Jaringan'],
            ],
            [
                'id' => 11,
                'researcher_id' => 6,
                'title' => 'Klasifikasi Penyakit Daun Padi Menggunakan Convolutional Neural Network Ringan',
                'slug' => 'klasifikasi-penyakit-daun-padi-convolutional-neural-network-ringan',
                'type' => 'Jurnal',
                'year' => 2025,
                'venue' => 'Jurnal Ilmu Komputer dan Informasi',
                'publisher' => 'Fakultas Ilmu Komputer Universitas Indonesia',
                'identifier' => 'DOI: 10.21609/ITN.2025.4471',
                'doi_url' => 'https://doi.org/10.21609/ITN.2025.4471',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Deteksi dini penyakit daun padi membantu petani mengurangi kerugian hasil panen. Penelitian ini merancang arsitektur Convolutional Neural Network ringan dengan teknik penggabungan fitur bertingkat agar dapat berjalan pada perangkat mobile di lapangan.',
                    'Model yang dilatih menggunakan data citra lapangan dengan augmentasi kondisi pencahayaan mencapai akurasi 96,2% pada enam kelas penyakit dan sehat. Ukuran model terkompresi di bawah 3 megabita dengan waktu inferensi rata-rata 45 milidetik pada ponsel kelas menengah.',
                ],
                'keywords' => ['Convolutional Neural Network', 'Pertanian Presisi', 'Klasifikasi Citra', 'Mobile'],
            ],
            [
                'id' => 12,
                'researcher_id' => 7,
                'title' => 'Model Prediktif Pemeliharaan Berbasis Data Sensor Getaran untuk Motor Induksi Industri',
                'slug' => 'model-prediktif-pemeliharaan-sensor-getaran-motor-induksi',
                'type' => 'Prosiding',
                'year' => 2026,
                'venue' => 'Symposium on Industrial Automation',
                'publisher' => 'Industrial Automation Society',
                'identifier' => 'DOI: 10.1109/ITN.2026.0330',
                'doi_url' => 'https://doi.org/10.1109/ITN.2026.0330',
                'link_label' => 'Buka Tautan DOI',
                'abstract' => [
                    'Pemeliharaan prediktif motor induksi dapat mengurangi waktu henti produksi secara signifikan. Studi ini mengolah data sensor getaran dari beberapa unit motor industri menggunakan ekstraksi fitur domain waktu dan frekuensi yang digabungkan dengan model pohon keputusan teraugmentasi.',
                    'Model mampu mengidentifikasi ketidakseimbangan rotor dan kerusakan bantalan dengan akurasi 94,7% pada data uji lapangan. Sistem juga menyediakan peringkat prioritas pemeliharaan yang membantu teknisi merencanakan inspeksi secara lebih terarah.',
                ],
                'keywords' => ['Pemeliharaan Prediktif', 'Sensor Getaran', 'Motor Induksi', 'Otomasi Industri'],
            ],
        ];

        $publications = collect($publications)->map(function (array $publication, int $index): array {
            $publication['order'] = $index;

            return $publication;
        })->sortByDesc(fn (array $publication): int => $publication['year'] * 1000 - $publication['order'])->values();

        return static::$publicationsCache = $publications;
    }

    /**
     * @param  Collection<int, array<string, mixed>>|null  $publications
     * @return Collection<int, array<string, mixed>>
     */
    public static function publicationsWithResearchers(?Collection $publications = null): Collection
    {
        $researchers = static::researchers()->keyBy('id');
        $publications ??= static::publications();

        return $publications->map(function (array $publication) use ($researchers): array {
            $publication['researcher'] = $researchers->get($publication['researcher_id']);

            return $publication;
        })->values();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findPublication(string $slug): ?array
    {
        $publication = static::publications()->firstWhere('slug', $slug);

        if ($publication === null) {
            return null;
        }

        $publication['researcher'] = static::findResearcher((int) $publication['researcher_id']);

        return $publication;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function publicationsByResearcher(int $researcherId): Collection
    {
        return static::publicationsWithResearchers(
            static::publications()->where('researcher_id', $researcherId)->values()
        );
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function researchersWithPublicationCounts(): Collection
    {
        $counts = static::publications()
            ->groupBy('researcher_id')
            ->map(fn (Collection $items): int => $items->count());

        return static::researchers()->map(function (array $researcher) use ($counts): array {
            $researcher['publication_count'] = (int) ($counts->get($researcher['id']) ?? 0);

            return $researcher;
        })->values();
    }

    /**
     * @return list<int>
     */
    public static function publicationYears(): array
    {
        return static::publications()
            ->pluck('year')
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    public static function publicationTypes(): array
    {
        return ['Jurnal', 'Prosiding', 'Buku', 'Paten/Riset'];
    }

    /**
     * Paginasi koleksi array dengan mempertahankan query string.
     *
     * @param  Collection<int, array<string, mixed>>  $items
     */
    public static function paginate(Collection $items, int $perPage, Request $request, string $pageName = 'page'): LengthAwarePaginator
    {
        $total = $items->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $request->query($pageName, 1)), $lastPage);
        $slice = $items->forPage($page, $perPage)->values();

        return new LengthAwarePaginator($slice, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }
}
