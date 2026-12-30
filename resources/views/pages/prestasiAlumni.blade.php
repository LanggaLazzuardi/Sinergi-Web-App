@extends('layouts.app')

@section('title', 'Prestasi & Alumni - Sinergi Sanggar Konversi Energi')

@php
    $prestasiList = collect([
        [
            'tahun' => '2025',
            'tingkat' => 'TINGKAT NASIONAL',
            'badge_class' => 'bg-success-subtle text-success',
            'judul' => 'Penghargaan Karya Inovasi Pelajar',
            'deskripsi' => 'Desain lampu malam otomatis bertenaga surya.',
        ],
        [
            'tahun' => '2025',
            'tingkat' => 'TINGKAT KOTA',
            'badge_class' => 'bg-success-subtle text-success',
            'judul' => 'Juara Harapan Lomba Desain Produk',
            'deskripsi' => 'Konsep alat pengolah sampah organik menjadi biogas.',
        ],
        [
            'tahun' => '2026',
            'tingkat' => 'TINGKAT NASIONAL',
            'badge_class' => 'bg-success-subtle text-success',
            'judul' => 'Juara 1 Lomba Inovasi Energi Terbarukan',
            'deskripsi' => 'Kategori pembangkit surya skala rumah tangga.',
        ],
        [
            'tahun' => '2026',
            'tingkat' => 'TINGKAT PROVINSI',
            'badge_class' => 'bg-success-subtle text-success',
            'judul' => 'Finalis Pameran Sains Pelajar',
            'deskripsi' => 'Prototipe kincir angin mini dengan sistem penyimpanan daya.',
        ],
    ])
        ->sortBy('tahun')
        ->values();

    $alumniList = [
        [
            'inisial' => 'ATZ',
            'nama' => 'Muhammad F',
            'angkatan' => 'Alumni 2025',
            'profil' => 'Kini bekerja sebagai teknisi instalasi PLTS di sebuah perusahaan energi swasta.',
            'kiprah' => 'Memasang sistem surya untuk puluhan rumah warga dan sekolah di pedesaan.',
        ],
        [
            'inisial' => 'MAN',
            'nama' => 'Muhammad Alfian Noer',
            'angkatan' => 'Alumni 2020',
            'profil' => 'Mahasiswi teknik elektro yang fokus pada sistem penyimpanan energi.',
            'kiprah' => 'Juara pada kompetisi karya tulis ilmiah bidang energi terbarukan.',
        ],
        [
            'inisial' => 'MAN',
            'nama' => 'Muhammad Alfian Noer',
            'angkatan' => 'Alumni 2020',
            'profil' => 'Mahasiswi teknik elektro yang fokus pada sistem penyimpanan energi.',
            'kiprah' => 'Juara pada kompetisi karya tulis ilmiah bidang energi terbarukan.',
        ],
        [
            'inisial' => 'MAN',
            'nama' => 'Muhammad Alfian Noer',
            'angkatan' => 'Alumni 2020',
            'profil' => 'Mahasiswi teknik elektro yang fokus pada sistem penyimpanan energi.',
            'kiprah' => 'Juara pada kompetisi karya tulis ilmiah bidang energi terbarukan.',
        ],
        [
            'inisial' => 'BS',
            'nama' => 'Bagas Saputra',
            'angkatan' => 'Alumni 2021',
            'profil' => 'Pendiri usaha kecil pengolahan limbah organik menjadi energi dan pupuk.',
            'kiprah' => 'Menjadi mentor muda untuk peserta baru di sanggar.',
        ],
        [
            'inisial' => 'MAN',
            'nama' => 'Muhammad Alfian Noer',
            'angkatan' => 'Alumni 2020',
            'profil' => 'Mahasiswi teknik elektro yang fokus pada sistem penyimpanan energi.',
            'kiprah' => 'Juara pada kompetisi karya tulis ilmiah bidang energi terbarukan.',
        ],
    ];
@endphp

@section('content')
    <section class="py-4 py-md-5">
        <div class="container">
            <div class="mb-3">
                <a href="{{ route('home') }}#beranda"
                    class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <div class="mb-4 pb-2 border-bottom border-light-subtle">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-2 fw-semibold small">
                    Prestasi
                </span>
                <h1 class="fw-bold fs-4 text-dark mb-1 mt-1">
                    Capaian yang kami banggakan.
                </h1>
                <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify;">
                    Penghargaan dan prestasi peserta sanggar dalam lomba dan pameran inovasi energi.
                </p>
            </div>

            <div class="row g-3 g-md-4">
                @foreach ($prestasiList as $item)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 rounded-2 border border-light-subtle shadow-none p-3 p-lg-4 d-flex flex-column min-w-0">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <span class="badge rounded-pill bg-light text-dark border border-light-subtle px-2 py-1 small">
                                    {{ $item['tahun'] }}
                                </span>
                                <div class="rounded-circle bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center flex-shrink-0"
                                    style="width: 36px; height: 36px;">
                                    <i class="bi bi-award small"></i>
                                </div>
                            </div>
                            
                            <div class="mb-2">
                                <span class="badge {{ $item['badge_class'] }} fw-semibold text-uppercase rounded-1 px-2 py-1">
                                    {{ $item['tingkat'] }}
                                </span>
                            </div>

                            <h2 class="fw-bold fs-6 text-dark mb-1">
                                {{ $item['judul'] }}
                            </h2>
                            <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify;">
                                {{ $item['deskripsi'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pt-2 pb-4 pb-md-5">
        <div class="container">
            <h2 class="fw-bold fs-5 text-dark mb-3">Jejak Alumni</h2>

            <div class="row g-3 g-md-4">
                @foreach ($alumniList as $alumni)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 rounded-2 border border-light-subtle shadow-none p-3 p-lg-4 d-flex flex-column min-w-0">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0 small"
                                    style="width: 44px; height: 44px;">
                                    {{ $alumni['inisial'] }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="fw-bold fs-6 text-dark mb-0 text-truncate">{{ $alumni['nama'] }}</h3>
                                    <div class="text-success small fw-semibold">
                                        {{ $alumni['angkatan'] }}
                                    </div>
                                </div>
                            </div>

                            <p class="text-secondary small mb-3" style="line-height: 1.55; text-align: justify;">
                                {{ $alumni['profil'] }}
                            </p>

                            <div class="mt-auto pt-3 border-top border-light-subtle">
                                <div class="fw-bold text-dark small mb-1">Jejak kiprah</div>
                                <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify;">
                                    {{ $alumni['kiprah'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
