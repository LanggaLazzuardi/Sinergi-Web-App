@extends('layouts.app')

@section('title', 'Beranda - Sanggar Konversi Energi')

@push('styles')
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Inter", sans-serif;
            text-align: justify;
            text-justify: inter-word;
        }

        .navbar .nav-link.active {
            font-weight: 600 !important;
            color: #0d6efd !important;
            background-color: #e7f1ff !important;
        }

        .navbar,
        .navbar *,
        .btn,
        .badge,
        .alert,
        .modal-header,
        .modal-footer,
        .input-group,
        .form-label,
        .form-control,
        .form-select,
        .card-header,
        .pagination,
        .breadcrumb,
        .nav,
        .dropdown-menu,
        table,
        th,
        td,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .text-center,
        .text-start,
        .text-end {
            text-align: inherit;
        }

        .text-center {
            text-align: center !important;
        }

        .text-start {
            text-align: left !important;
        }

        .text-end {
            text-align: right !important;
        }

        .navbar,
        .btn,
        .badge,
        .modal-header,
        .modal-footer,
        .input-group-text,
        .form-label,
        th {
            text-align: left;
        }

        .section-anchor {
            scroll-margin-top: 72px;
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section id="beranda" class="py-4 py-md-5 section-anchor">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-12 col-lg-6 order-2 order-lg-1 text-start">
                    <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold small">
                        Sanggar Konversi Energi
                    </span>

                    <h1 class="fw-bold fs-3 text-dark mb-2" style="line-height: 1.3">
                        Wadah Pelajar Berinovasi untuk Energi &amp; Masa Depan Berkelanjutan.
                    </h1>

                    <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify">
                        SINERGI membimbing generasi muda mengubah ide kreatif menjadi produk teknologi tepat guna
                        dan energi terbarukan—mulai dari riset, pelatihan wirausaha, kompetisi nasional, hingga proyek
                        sosial berdampak nyata.
                    </p>

                    <div class="d-flex flex-wrap gap-2 justify-content-start">
                        <a href="{{ route('inovasi') }}" class="btn btn-warning btn-sm fw-semibold px-3 py-2">
                            Jelajahi Produk
                        </a>
                        <a href="{{ route('pelatihan') }}" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2">
                            Daftar Pelatihan
                        </a>
                    </div>
                </div>

                <div class="col-12 col-lg-6 order-1 order-lg-2">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm bg-body-secondary">
                        <img
                            src="{{ asset('img/jia.jpeg') }}"
                            class="w-100 h-100 object-fit-cover"
                            alt="Kegiatan Sanggar Konversi Energi"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Sanggar -->
    <section id="tentang" class="py-4 py-md-5 section-anchor" style="background-color: #f2f8ff">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-12 col-lg-5 text-start">
                    <span class="badge rounded-pill text-success bg-success-subtle px-3 py-2 mb-2 fw-semibold small">
                        Tentang Sanggar
                    </span>

                    <h2 class="fw-bold fs-4 text-dark mb-3" style="line-height: 1.3">
                        Ruang kecil untuk gagasan energi yang besar.
                    </h2>

                    <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify">
                        SINERGI adalah wadah belajar dan berkarya bagi pelajar untuk mengembangkan solusi energi
                        terbarukan serta teknologi tepat guna secara aplikatif. Dari perancangan prototipe hingga
                        pemanfaatan limbah dan sistem pintar, setiap gagasan diarahkan agar dapat diuji dan
                        diterapkan langsung.
                    </p>

                    <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify">
                        Didampingi mentor berpengalaman, peserta tidak hanya mengasah keterampilan teknis dan
                        kewirausahaan, tetapi juga dipersiapkan untuk menembus kompetisi, pameran karya, proyek
                        sosial, hingga akses permodalan.
                    </p>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="d-flex flex-column gap-2 gap-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0 bg-primary-subtle text-primary"
                                    style="width: 40px; height: 40px">
                                    <i class="bi bi-lightning-charge-fill fs-6"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="fs-6 fw-bold text-dark mb-1">Pelatihan &amp; Praktik Energi</h3>
                                    <p class="text-secondary small mb-0" style="line-height: 1.5; text-align: justify">
                                        Belajar langsung merakit, menguji, dan mengembangkan inovasi energi terbarukan
                                        serta alat tepat guna melalui sesi pelatihan terarah.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0 bg-success-subtle text-success"
                                    style="width: 40px; height: 40px">
                                    <i class="bi bi-trophy-fill fs-6"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="fs-6 fw-bold text-dark mb-1">Coaching, Lomba &amp; Pameran</h3>
                                    <p class="text-secondary small mb-0" style="line-height: 1.5; text-align: justify">
                                        Pendampingan intensif untuk mematangkan karya agar siap ditampilkan dalam
                                        pameran inovasi maupun ajang perlombaan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0 bg-warning-subtle text-warning-emphasis"
                                    style="width: 40px; height: 40px">
                                    <i class="bi bi-rocket-takeoff-fill fs-6"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="fs-6 fw-bold text-dark mb-1">Sosial Project &amp; Permodalan</h3>
                                    <p class="text-secondary small mb-0" style="line-height: 1.5; text-align: justify">
                                        Mendorong inovasi berkelanjutan yang memberi manfaat bagi masyarakat sekaligus
                                        membuka peluang pengembangan dan permodalan usaha.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recap Organisasi -->
    <section id="recap" class="py-4 py-md-5 bg-white">
        <div class="container">
            <div class="row g-3 g-md-4">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="h-100 border border-light-subtle rounded-3 p-3 p-lg-4 bg-white">
                        <div class="text-primary fw-bold text-uppercase small mb-2">Total Partisipan</div>
                        <div class="text-dark fw-semibold fs-2 lh-1 mb-1">200+</div>
                        <div class="text-dark fw-medium fs-6 fs-md-5 mb-2">Pelajar Aktif</div>
                        <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify">
                            Total pelajar yang telah bergabung dan mengikuti pembinaan di sanggar.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <div class="h-100 border border-light-subtle rounded-3 p-3 p-lg-4 bg-white">
                        <div class="text-primary fw-bold text-uppercase small mb-2">Total Kegiatan</div>
                        <div class="text-dark fw-semibold fs-2 lh-1 mb-1">60+</div>
                        <div class="text-dark fw-medium fs-6 fs-md-5 mb-2">Program &amp; Event</div>
                        <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify">
                            Total pelatihan, workshop, pameran, dan proyek sosial yang terlaksana.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <div class="h-100 border border-light-subtle rounded-3 p-3 p-lg-4 bg-white">
                        <div class="text-primary fw-bold text-uppercase small mb-2">Produk Inovasi</div>
                        <div class="text-dark fw-semibold fs-2 lh-1 mb-1">15</div>
                        <div class="text-dark fw-medium fs-6 fs-md-5 mb-2">Karya Teruji</div>
                        <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify">
                            Total prototipe teknologi tepat guna dan energi terbarukan karya tim.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Pimpinan -->
    <section id="sambutan" class="py-4 py-md-5 bg-white section-anchor">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-12 col-lg-5">
                    <div class="overflow-hidden rounded-3 bg-white">
                        <img
                            src="{{ asset('img/founder.png') }}"
                            alt="Ketua / Pembina SINERGI"
                            class="d-block w-100 object-fit-cover"
                            style="max-height: 480px; object-position: top"
                            loading="lazy"
                        />
                    </div>
                </div>

                <div class="col-12 col-lg-7 text-start min-w-0">
                    <h2 class="fw-bold fs-4 text-dark mb-3">Harapan dan Komitmen Kami.</h2>

                    <p class="text-secondary small mb-2" style="line-height: 1.65; text-align: justify">
                        Kepada seluruh pelajar, mentor, mitra, dan masyarakat yang mendukung langkah kami.
                    </p>

                    <p class="text-secondary small mb-2" style="line-height: 1.65; text-align: justify">
                        Seiring perjalanan SINERGI dalam membina generasi muda, kami menyampaikan terima kasih atas
                        semangat belajar, kolaborasi, serta dedikasi seluruh anggota dalam mengembangkan solusi konversi
                        energi dan teknologi tepat guna yang aplikatif.
                    </p>

                    <p class="text-secondary small mb-2" style="line-height: 1.65; text-align: justify">
                        Kami percaya setiap gagasan sederhana dari ruang belajar pelajar memiliki potensi besar untuk
                        memberi manfaat nyata bagi lingkungan dan masyarakat sekitar.
                    </p>

                    <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify">
                        Bersama para pembina, sekolah mitra, dan komunitas, SINERGI berkomitmen terus menghadirkan ruang
                        praktik yang terarah, mendorong inovasi berkelanjutan, serta menyiapkan karya yang siap diuji dan
                        dikembangkan lebih jauh.
                    </p>

                    <div class="text-secondary small mb-3" style="line-height: 1.65">
                        <p class="mb-0">Terima kasih,</p>
                        <p class="mb-0">SINERGI,</p>
                        <p class="mb-0">Sanggar Konversi Energi</p>
                    </div>

                    <div class="pt-2 border-top border-light-subtle">
                        <div class="fw-bold text-dark small">Mohamad Wafirul Hadi, M.T, Gr. CT, SKA.</div>
                        <div class="text-secondary small">Ketua / Pembina SINERGI — Sanggar Konversi Energi</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet Our Team -->
    <section id="tim" class="py-4 py-md-5 bg-white section-anchor">
        <div class="container">
            <div class="mb-4 pb-2 border-bottom border-light-subtle">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-2 fw-semibold small">
                    Tim Kami
                </span>
                <h2 class="fw-bold fs-4 text-dark mb-1">Meet Our Team</h2>
                <p class="text-secondary small mb-0">
                    Tim di balik inovasi, riset, dan kegiatan Sanggar Konversi Energi.
                </p>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 rounded-3 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="ratio ratio-16x9 bg-body-secondary bg-opacity-50">
                            <div class="d-flex flex-column align-items-center justify-content-center text-secondary p-3">
                                <i class="bi bi-people fs-4 mb-1"></i>
                                <span class="small text-center">Foto Tim Sinergi</span>
                            </div>
                        </div>

                        <div class="card-body p-3 p-lg-4 d-flex flex-column">
                            <h3 class="fs-6 fw-bold text-dark mb-2">Sinergi</h3>
                            <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Sinergi dalam mengembangkan
                                inovasi di sanggar.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 rounded-3 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="ratio ratio-16x9 bg-body-secondary bg-opacity-50">
                            <div class="d-flex flex-column align-items-center justify-content-center text-secondary p-3">
                                <i class="bi bi-people fs-4 mb-1"></i>
                                <span class="small text-center">Foto Tim Vanguard</span>
                            </div>
                        </div>

                        <div class="card-body p-3 p-lg-4 d-flex flex-column">
                            <h3 class="fs-6 fw-bold text-dark mb-2">Vanguard</h3>
                            <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Vanguard dalam riset dan
                                pengembangan proyek energi.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 rounded-3 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="ratio ratio-16x9 bg-body-secondary bg-opacity-50">
                            <div class="d-flex flex-column align-items-center justify-content-center text-secondary p-3">
                                <i class="bi bi-people fs-4 mb-1"></i>
                                <span class="small text-center">Foto Tim Badoogi</span>
                            </div>
                        </div>

                        <div class="card-body p-3 p-lg-4 d-flex flex-column">
                            <h3 class="fs-6 fw-bold text-dark mb-2">Badoogi</h3>
                            <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Badoogi dalam kolaborasi dan
                                eksekusi karya.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video YouTube -->
    <section id="video" class="py-4 py-md-5 bg-light section-anchor">
        <div class="container">
            <div class="text-center mb-4">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-2 fw-semibold small">
                    Dokumentasi SINERGI
                </span>
                <h2 class="fw-bold fs-4 text-dark mb-1">Video Kegiatan Kami</h2>
                <p class="text-secondary small mb-0">
                    Kenali lebih dekat kegiatan, pelatihan, dan karya inovasi energi terbarukan SINERGI.
                </p>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden bg-white">
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://www.youtube.com/embed/ID_VIDEO_1"
                                title="Profil SINERGI"
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                            ></iframe>
                        </div>
                        <div class="card-body p-3 p-lg-4">
                            <h3 class="fs-6 fw-bold text-dark mb-1">Profil SINERGI</h3>
                            <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify">
                                Mengenal lebih dekat Sanggar Konversi Energi.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden bg-white">
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://www.youtube.com/embed/ID_VIDEO_2"
                                title="Kegiatan Pelatihan"
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                            ></iframe>
                        </div>
                        <div class="card-body p-3 p-lg-4">
                            <h3 class="fs-6 fw-bold text-dark mb-1">Kegiatan Pelatihan</h3>
                            <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify">
                                Dokumentasi kegiatan pelatihan SINERGI.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden bg-white">
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://www.youtube.com/embed/ID_VIDEO_3"
                                title="Inovasi Energi"
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                            ></iframe>
                        </div>
                        <div class="card-body p-3 p-lg-4">
                            <h3 class="fs-6 fw-bold text-dark mb-1">Inovasi Energi</h3>
                            <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify">
                                Karya dan inovasi teknologi energi terbarukan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jejak Prestasi & Kolaborasi -->
    <section id="kolaborasi" class="py-4 py-md-5 bg-white section-anchor">
        <div class="container text-center mb-4">
            <h2 class="fw-bold fs-4 text-dark mb-1">Jejak Prestasi &amp; Kolaborasi</h2>
            <p class="text-secondary small mb-0">
                Bersama lembaga, organisasi, dan mitra dalam perjalanan Sinergi.
            </p>
        </div>

        <div class="logo-slider">
            <div class="logo-track">
                @foreach ((array) config('logo.list', []) as $logo)
                    <div class="logo-item">
                        <img
                            src="{{ asset('img/partners/' . $logo) }}"
                            alt="Logo mitra SINERGI"
                            loading="lazy"
                        />
                    </div>
                @endforeach

                @foreach ((array) config('logo.list', []) as $logo)
                    <div class="logo-item" aria-hidden="true">
                        <img
                            src="{{ asset('img/partners/' . $logo) }}"
                            alt=""
                            loading="lazy"
                        />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const navBeranda = document.getElementById("nav-beranda");
            const navTentang = document.getElementById("nav-tentang");
            const sectionTentang = document.getElementById("tentang");

            if (!navBeranda || !navTentang || !sectionTentang) return;

            const navItems = [navBeranda, navTentang];

            const setActiveHomeNav = (target) => {
                navItems.forEach((link) => link.classList.remove("active"));
                target.classList.add("active");
            };

            navBeranda.addEventListener("click", () => setActiveHomeNav(navBeranda));
            navTentang.addEventListener("click", () => setActiveHomeNav(navTentang));

            let ticking = false;
            window.addEventListener(
                "scroll",
                () => {
                    if (ticking) return;
                    ticking = true;

                    window.requestAnimationFrame(() => {
                        const isPastTentang = sectionTentang.getBoundingClientRect().top <= 140;
                        setActiveHomeNav(isPastTentang ? navTentang : navBeranda);
                        ticking = false;
                    });
                },
                { passive: true }
            );
        })();
    </script>
@endpush
