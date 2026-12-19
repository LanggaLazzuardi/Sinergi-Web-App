@extends('layouts.app')

@section('title', 'Pelatihan - Sinergi Sanggar Konversi Energi')

@php
    $pelatihanList = [
        [
            'id' => 'dasar-konversi-energi',
            'judul' => 'Dasar Konversi Energi',
            'tanggal_badge' => ['hari' => '10', 'bulan_tahun' => 'JAN 2027'],
            'tanggal' => 'Mulai 10 Januari 2027',
            'waktu' => 'Sabtu, 10.00–12.00 WIB',
            'tempat' => 'Lab Energi & Workshop SINERGI',
            'durasi' => '8 pertemuan',
            'peserta' => 'Pelajar SMP & SMA',
            'deskripsi_singkat' => 'Pengenalan sel surya, generator, dan rangkaian sederhana untuk pemula.',
            'deskripsi_lengkap' =>
                'Program pengenalan komprehensif mengenai prinsip dasar konversi energi, pengukuran tegangan/arus, perancangan rangkaian kelistrikan dasar, serta praktik perakitan modul sel surya dan generator mini untuk pemula.',
        ],
        [
            'id' => 'robotika-mikrokontroler',
            'judul' => 'Robotika & Mikrokontroler',
            'tanggal_badge' => ['hari' => '16', 'bulan_tahun' => 'JAN 2027'],
            'tanggal' => 'Mulai 16 Januari 2027',
            'waktu' => 'Sabtu, 13.00–15.30 WIB',
            'tempat' => 'Ruang Praktik Elektronika & IoT SINERGI',
            'durasi' => '10 pertemuan',
            'peserta' => 'Kelas lanjutan',
            'deskripsi_singkat' => 'Membuat sistem otomatis yang membaca sensor dan mengatur energi secara efisien.',
            'deskripsi_lengkap' =>
                'Kelas lanjutan yang membahas pemrograman mikrokontroler, pembacaan sensor lingkungan/energi, kendali aktuator, serta perancangan sistem otomasi dan manajemen daya efisien.',
        ],
        [
            'id' => 'energi-surya-angin',
            'judul' => 'Energi Surya & Angin',
            'tanggal_badge' => ['hari' => '23', 'bulan_tahun' => 'JAN 2027'],
            'tanggal' => 'Mulai 23 Januari 2027',
            'waktu' => 'Minggu, 08.00–11.00 WIB',
            'tempat' => 'Area Uji Terbuka & Bengkel SINERGI',
            'durasi' => '6 pertemuan',
            'peserta' => 'Umum',
            'deskripsi_singkat' => 'Merancang pembangkit mini surya dan kincir angin, lalu mengujinya di area terbuka.',
            'deskripsi_lengkap' =>
                'Pelatihan praktik perancangan dan pengujian prototipe pembangkit listrik tenaga surya (PLTS) skala kecil serta turbin angin mini, lengkap dengan analisis performa daya di area terbuka.',
        ],
        [
            'id' => 'desain-prototipe-inovasi',
            'judul' => 'Desain Prototipe Inovasi',
            'tanggal_badge' => ['hari' => '30', 'bulan_tahun' => 'JAN 2027'],
            'tanggal' => 'Mulai 30 Januari 2027',
            'waktu' => 'Sabtu, 09.00–12.00 WIB',
            'tempat' => 'Studio Desain & Inkubasi Karya SINERGI',
            'durasi' => '12 pertemuan',
            'peserta' => 'Pelajar & Umum',
            'deskripsi_singkat' =>
                'Dari ide ke produk: sketsa, pemilihan bahan, hingga presentasi karya di akhir program.',
            'deskripsi_lengkap' =>
                'Pendampingan penuh mengubah gagasan menjadi prototipe siap uji dan presentasi—mencakup identifikasi masalah, pembuatan sketsa/desain, pemilihan material, perakitan, hingga pitching karya.',
        ],
    ];
@endphp

@section('content')
    {{-- Katalog Pelatihan --}}
    <section class="py-4 py-md-5">
        <div class="container">
            {{-- Header --}}
            <div class="mb-4 pb-2 border-bottom border-light-subtle">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-2 fw-semibold small">
                    Pelatihan
                </span>
                <h1 class="fw-bold fs-4 text-dark mb-1 mt-1">
                    Katalog Pelatihan
                </h1>
                <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify;">
                    Klik Detail Pelatihan untuk melihat lokasi, jadwal, dan formulir pendaftaran.
                </p>
            </div>

            {{-- Daftar Katalog Pelatihan --}}
            <div class="row g-3 g-md-4">
                @foreach ($pelatihanList as $program)
                    <div class="col-12 col-md-6">
                        <div class="card h-100 rounded-2 border border-light-subtle shadow-none p-3 p-lg-4">
                            <div class="d-flex flex-column flex-sm-row align-items-start gap-3 h-100">
                                <div class="bg-primary-subtle text-primary rounded-2 px-3 py-2 text-center flex-shrink-0"
                                    style="min-width: 68px;">
                                    <div class="fw-bold fs-5 lh-1">{{ $program['tanggal_badge']['hari'] }}</div>
                                    <div class="fw-semibold text-uppercase mt-1 small">
                                        {{ $program['tanggal_badge']['bulan_tahun'] }}
                                    </div>
                                </div>

                                <div class="flex-grow-1 d-flex flex-column h-100 min-w-0 w-100">
                                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-1">
                                        <h2 class="fw-bold fs-6 text-dark mb-0">{{ $program['judul'] }}</h2>
                                        <span
                                            class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-medium small flex-shrink-0">
                                            {{ $program['peserta'] }}
                                        </span>
                                    </div>

                                    <p class="text-secondary small mb-2" style="line-height: 1.55; text-align: justify;">
                                        {{ $program['deskripsi_singkat'] }}
                                    </p>

                                    <div
                                        class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 text-secondary small mb-3">
                                        <span>
                                            <i class="bi bi-calendar3 text-primary me-1"></i>{{ $program['tanggal'] }}
                                        </span>
                                        <span>
                                            <i class="bi bi-clock text-primary me-1"></i>{{ $program['waktu'] }}
                                        </span>
                                    </div>

                                    <div class="mt-auto pt-2 border-top border-light-subtle">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm w-100 w-sm-auto fw-medium d-inline-flex align-items-center justify-content-center gap-1"
                                            data-bs-toggle="modal" data-bs-target="#detailPelatihan-{{ $program['id'] }}">
                                            <span>Detail Pelatihan</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Modal Detail Pelatihan (Informasi Tempat + Form Pendaftaran) --}}
    @foreach ($pelatihanList as $program)
        <div class="modal fade" id="detailPelatihan-{{ $program['id'] }}" tabindex="-1"
            aria-labelledby="modalPelatihanLabel-{{ $program['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content rounded-3 border-0 shadow">
                    <div class="modal-header border-bottom border-light-subtle px-3 px-lg-4 py-3">
                        <div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
                            <h2 class="modal-title fw-bold fs-6 text-dark mb-0"
                                id="modalPelatihanLabel-{{ $program['id'] }}">
                                {{ $program['judul'] }}
                            </h2>
                            <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-medium small">
                                {{ $program['peserta'] }}
                            </span>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-3 p-lg-4">
                        <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify;">
                            {{ $program['deskripsi_lengkap'] }}
                        </p>

                        <div class="bg-light rounded-2 p-3 border border-light-subtle mb-3">
                            <h3 class="fw-bold text-dark small text-uppercase mb-2">
                                Informasi Tempat &amp; Pelaksanaan
                            </h3>
                            <div class="row g-2 small">
                                <div class="col-12 col-sm-6 min-w-0">
                                    <div class="text-secondary">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                                        <strong class="text-dark">Tempat</strong>
                                    </div>
                                    <div class="text-dark fw-medium text-break">{{ $program['tempat'] }}</div>
                                </div>
                                <div class="col-12 col-sm-6 min-w-0">
                                    <div class="text-secondary">
                                        <i class="bi bi-calendar3 text-primary me-1"></i>
                                        <strong class="text-dark">Tanggal</strong>
                                    </div>
                                    <div class="text-dark fw-medium">{{ $program['tanggal'] }}</div>
                                </div>
                                <div class="col-12 col-sm-6 min-w-0">
                                    <div class="text-secondary">
                                        <i class="bi bi-clock text-primary me-1"></i>
                                        <strong class="text-dark">Waktu</strong>
                                    </div>
                                    <div class="text-dark fw-medium">{{ $program['waktu'] }}</div>
                                </div>
                                <div class="col-12 col-sm-6 min-w-0">
                                    <div class="text-secondary">
                                        <i class="bi bi-collection text-primary me-1"></i>
                                        <strong class="text-dark">Durasi</strong>
                                    </div>
                                    <div class="text-dark fw-medium">{{ $program['durasi'] }}</div>
                                </div>
                            </div>
                        </div>

                        <hr class="border-light-subtle my-3">

                        <h3 class="fw-bold fs-6 text-dark mb-1">Form Pendaftaran</h3>
                        <p class="text-secondary small mb-3" style="line-height: 1.55; text-align: justify;">
                            Lengkapi data di bawah ini untuk mendaftar program <strong
                                class="text-dark">{{ $program['judul'] }}</strong>.
                        </p>

                        <div class="alert alert-success d-none small rounded-2 pendaftaran-alert" role="alert">
                            Pendaftaran untuk <strong class="text-dark">{{ $program['judul'] }}</strong> terkirim! Tim
                            SINERGI akan segera menghubungi Anda.
                        </div>

                        <form class="pendaftaran-modal-form">
                            <input type="hidden" name="program" value="{{ $program['judul'] }}">

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold small text-dark mb-1">Nama</label>
                                    <input type="text" class="form-control form-control-sm rounded-2"
                                        placeholder="Contoh: Utami Trisna Kinanti" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold small text-dark mb-1">Instansi</label>
                                    <input type="text" class="form-control form-control-sm rounded-2"
                                        placeholder="Contoh: SMKN 54 Jakarta" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold small text-dark mb-1">No. Telp</label>
                                    <input type="tel" class="form-control form-control-sm rounded-2"
                                        placeholder="Contoh: 081234567890" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold small text-dark mb-1">
                                        Foto KTP <span class="text-secondary fw-normal">(opsional)</span>
                                    </label>
                                    <input type="file" class="form-control form-control-sm rounded-2"
                                        accept="image/*">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-dark mb-1">Alamat</label>
                                    <textarea class="form-control form-control-sm rounded-2" rows="2"
                                        placeholder="Contoh: Jl. Contoh No. 12, Jakarta" required></textarea>
                                </div>
                            </div>

                            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                                <button type="submit" class="btn btn-warning btn-sm fw-semibold">
                                    Kirim Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.pendaftaran-modal-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const modalBody = form.closest('.modal-body');
                const alertBox = modalBody ? modalBody.querySelector('.pendaftaran-alert') : null;
                if (alertBox) {
                    alertBox.classList.remove('d-none');
                }
                form.reset();
            });
        });
    </script>
@endpush
