<?php

use Illuminate\Support\Facades\Route;

$beritaList = collect([
    [
        'slug' => 'dari-gagasan-menjadi-karya-semangat-inovasi-di-sanggar-konversi-energi',
        'badge' => 'PRESTASI',
        'badge_class' => 'bg-success-subtle text-success',
        'tanggal' => '12 Desember 2026',
        'timestamp' => '2026-12-12',
        'penulis' => 'Tim Redaksi SINERGI',
        'gambar' => null,
        'judul' => 'Dari Gagasan Menjadi Karya: Semangat Inovasi di Sanggar Konversi Energi',
        'ringkasan' => 'Mengenal proses belajar dan berkarya di SINERGI, tempat pelajar mengeksplorasi ilmu konversi energi, mengembangkan prototype, serta berkolaborasi menciptakan solusi teknologi tepat guna.',
        'paragraf' => [
            'Mengenal proses belajar dan berkarya di SINERGI, tempat pelajar mengeksplorasi ilmu konversi energi, mengembangkan prototype, serta berkolaborasi menciptakan solusi teknologi tepat guna.',
            'Selama proses pembinaan, peserta tidak hanya mempelajari teori dasar kelistrikan dan energi terbarukan, tetapi juga merakit alat secara langsung, mengujinya di lapangan, hingga mempresentasikan hasil karya di berbagai ajang kompetisi dan pameran.',
            'Pendekatan berbasis proyek ini membantu pelajar memahami kendala teknis sejak tahap perancangan, menguji keandalan perangkat, dan menyempurnakan solusi agar dapat diterapkan secara nyata.',
        ],
    ],
    [
        'slug' => 'workshop-kincir-angin-mini-digelar-di-tiga-sekolah-pesisir',
        'badge' => 'KEGIATAN',
        'badge_class' => 'bg-primary-subtle text-primary',
        'tanggal' => '5 Desember 2026',
        'timestamp' => '2026-12-05',
        'penulis' => 'Tim Kegiatan SINERGI',
        'gambar' => null,
        'judul' => 'Workshop kincir angin mini digelar di tiga sekolah pesisir',
        'ringkasan' => 'Peserta belajar merakit turbin sederhana dan mengukur daya yang dihasilkan di area terbuka.',
        'paragraf' => [
            'Peserta belajar merakit turbin sederhana dan mengukur daya yang dihasilkan di area terbuka.',
            'Kegiatan praktik langsung ini mengajak siswa memahami hubungan bentuk bilah, kecepatan angin, dan keluaran tegangan listrik secara terukur.',
            'Di akhir sesi, setiap kelompok memaparkan hasil pengukuran dan evaluasi efisiensi turbin mini yang mereka rakit.',
        ],
    ],
    [
        'slug' => 'sinergi-menjalin-kerja-sama-dengan-komunitas-energi-desa',
        'badge' => 'INOVASI ENERGI',
        'badge_class' => 'bg-success-subtle text-success',
        'tanggal' => '28 November 2026',
        'timestamp' => '2026-11-28',
        'penulis' => 'Tim Kemitraan SINERGI',
        'gambar' => null,
        'judul' => 'SINERGI menjalin kerja sama dengan komunitas energi desa',
        'ringkasan' => 'Kerja sama ini membuka program pendampingan bagi pelajar untuk membangun biogas skala rumah tangga.',
        'paragraf' => [
            'Kerja sama ini membuka program pendampingan bagi pelajar untuk membangun biogas skala rumah tangga.',
            'Melalui kolaborasi ini, peserta dapat melihat langsung penerapan teknologi bioenergi di masyarakat sekaligus merancang solusi yang relevan dengan kebutuhan warga.',
        ],
    ],
    [
        'slug' => 'pendaftaran-gelombang-pertama-program-januari-2027-dibuka',
        'badge' => 'KOLABORASI TIM',
        'badge_class' => 'bg-warning-subtle text-warning-emphasis',
        'tanggal' => '20 November 2026',
        'timestamp' => '2026-11-20',
        'penulis' => 'Panitia Pelatihan SINERGI',
        'gambar' => null,
        'judul' => 'Pendaftaran gelombang pertama program Januari 2027 dibuka',
        'ringkasan' => 'Empat program pelatihan dibuka untuk pelajar SMP dan SMA. Kuota terbatas untuk setiap kelas.',
        'paragraf' => [
            'Empat program pelatihan dibuka untuk pelajar SMP dan SMA. Kuota terbatas untuk setiap kelas agar pendampingan praktik berjalan maksimal.',
            'Calon peserta dapat memilih kelas Dasar Konversi Energi, Robotika & Mikrokontroler, Energi Surya & Angin, maupun Desain Prototipe Inovasi melalui halaman pendaftaran pelatihan.',
        ],
    ],
])->sortByDesc('timestamp')->values();

Route::view('/', 'pages.index')->name('home');
Route::view('/inovasi', 'pages.inovasi')->name('inovasi');

Route::get('/berita', function () use ($beritaList) {
    return view('pages.berita', ['beritaList' => $beritaList]);
})->name('berita');

Route::get('/berita/{slug}', function (string $slug) use ($beritaList) {
    $berita = $beritaList->firstWhere('slug', $slug);
    abort_unless($berita, 404);

    $beritaTerkait = $beritaList->where('slug', '!=', $slug)->take(3);

    return view('pages.berita-detail', [
        'berita' => $berita,
        'beritaTerkait' => $beritaTerkait,
    ]);
})->name('berita.detail');

Route::view('/pelatihan', 'pages.pelatihan')->name('pelatihan');
Route::view('/prestasiAlumni', 'pages.prestasiAlumni')->name('prestasiAlumni');
