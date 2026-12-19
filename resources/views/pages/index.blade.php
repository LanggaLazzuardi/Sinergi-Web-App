@extends('layouts.app')

@section('title', 'Beranda - Sanggar Konversi Energi')

@section('content')
    <!-- Jumbotron / Hero Section -->
    <section id="beranda" class="py-4 py-lg-5" style="scroll-margin-top: 72px">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-lg-6 order-2 order-lg-1 text-start">
                    <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold">
                        Sanggar Konversi Energi
                    </span>

                    <h5 class="fw-bold hero-title mb-3">
                        Wadah Pelajar Berinovasi untuk Energi &amp; Masa Depan
                        Berkelanjutan.
                    </h5>

                    <p class="text-secondary mb-4" style="line-height: 1.7">
                        SINERGI membimbing generasi muda mengubah ide kreatif menjadi
                        produk teknologi tepat guna dan energi terbarukan—mulai dari
                        riset, pelatihan wirausaha, kompetisi nasional, hingga proyek
                        sosial berdampak nyata.
                    </p>

                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-start">
                        <a href="{{ route('inovasi') }}" class="btn btn-warning fw-semibold px-4 py-2">
                            Jelajahi Inovasi
                        </a>
                        <a href="{{ route('pelatihan') }}" class="btn btn-outline-primary fw-semibold px-4 py-2">
                            Daftar Pelatihan
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 order-1 order-lg-2">
                    <img src="{{ asset('img/jia.jpeg') }}" class="img-fluid rounded-4 shadow-sm hero-img"
                        alt="Kegiatan Sanggar Konversi Energi" />
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="py-5" style="background-color: #f2f8ff; scroll-margin-top: 72px">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-lg-6 text-start">
                    <span class="badge rounded-pill text-success bg-success-subtle px-3 py-2 mb-3 fw-semibold">
                        Tentang Sanggar
                    </span>

                    <h2 class="fw-bold hero-title mb-3">
                        Ruang kecil untuk gagasan energi yang besar.
                    </h2>

                    <p class="text-secondary mb-3" style="line-height: 1.7">
                        SINERGI adalah wadah belajar dan berkarya bagi pelajar untuk
                        mengembangkan solusi energi terbarukan serta teknologi tepat guna
                        secara aplikatif. Dari perancangan prototipe hingga pemanfaatan
                        limbah dan sistem pintar, setiap gagasan diarahkan agar dapat
                        diuji dan diterapkan langsung.
                    </p>

                    <p class="text-secondary mb-0" style="line-height: 1.7">
                        Didampingi mentor berpengalaman, peserta tidak hanya mengasah
                        keterampilan teknis dan kewirausahaan, tetapi juga dipersiapkan
                        untuk menembus kompetisi, pameran karya, proyek sosial, hingga
                        akses permodalan.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-3">
                        <!-- Card 1 -->
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary flex-shrink-0"
                                    style="width: 48px; height: 48px; font-size: 1.25rem">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Pelatihan &amp; Praktik Energi</h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6">
                                        Belajar langsung merakit, menguji, dan mengembangkan
                                        inovasi energi terbarukan serta alat tepat guna melalui
                                        sesi pelatihan terarah.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success flex-shrink-0"
                                    style="width: 48px; height: 48px; font-size: 1.25rem">
                                    <i class="bi bi-trophy-fill"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Coaching, Lomba &amp; Pameran</h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6">
                                        Pendampingan intensif untuk mematangkan karya agar siap
                                        ditampilkan dalam pameran inovasi maupun ajang perlombaan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-warning-subtle text-warning-emphasis flex-shrink-0"
                                    style="width: 48px; height: 48px; font-size: 1.25rem">
                                    <i class="bi bi-rocket-takeoff-fill"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">
                                        Sosial Project &amp; Permodalan
                                    </h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6">
                                        Mendorong inovasi berkelanjutan yang memberi manfaat bagi
                                        masyarakat sekaligus membuka peluang pengembangan dan
                                        permodalan usaha.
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
    <section id="recap" class="py-5 bg-white">
        <div class="container">
            <div class="row gy-5 gx-lg-5">
                <!-- Kolom 1: Total Partisipan -->
                <div class="col-12 col-md-4">
                    <div class="text-primary fw-bold text-uppercase mb-3" style="font-size: 11px; letter-spacing: 0.08em">
                        Total Partisipan
                    </div>
                    <div class="text-dark fw-normal mb-1" style="font-size: clamp(2.5rem, 4vw, 3.5rem); line-height: 1.05">
                        200+
                    </div>
                    <div class="text-dark fw-normal mb-3" style="font-size: clamp(1.5rem, 2.4vw, 2rem); line-height: 1.2">
                        Pelajar Aktif
                    </div>
                    <p class="text-secondary small mb-0" style="line-height: 1.6">
                        Total pelajar yang telah bergabung dan mengikuti pembinaan di sanggar.
                    </p>
                </div>

                <!-- Kolom 2: Total Kegiatan -->
                <div class="col-12 col-md-4">
                    <div class="text-primary fw-bold text-uppercase mb-3" style="font-size: 11px; letter-spacing: 0.08em">
                        Total Kegiatan
                    </div>
                    <div class="text-dark fw-normal mb-1" style="font-size: clamp(2.5rem, 4vw, 3.5rem); line-height: 1.05">
                        60+
                    </div>
                    <div class="text-dark fw-normal mb-3" style="font-size: clamp(1.5rem, 2.4vw, 2rem); line-height: 1.2">
                        Program &amp; Event
                    </div>
                    <p class="text-secondary small mb-0" style="line-height: 1.6">
                        Total pelatihan, workshop, pameran, dan proyek sosial yang terlaksana.
                    </p>
                </div>

                <!-- Kolom 3: Produk Inovasi -->
                <div class="col-12 col-md-4">
                    <div class="text-primary fw-bold text-uppercase mb-3" style="font-size: 11px; letter-spacing: 0.08em">
                        Produk Inovasi
                    </div>
                    <div class="text-dark fw-normal mb-1" style="font-size: clamp(2.5rem, 4vw, 3.5rem); line-height: 1.05">
                        15
                    </div>
                    <div class="text-dark fw-normal mb-3" style="font-size: clamp(1.5rem, 2.4vw, 2rem); line-height: 1.2">
                        Karya Teruji
                    </div>
                    <p class="text-secondary small mb-0" style="line-height: 1.6">
                        Total prototipe teknologi tepat guna dan energi terbarukan karya tim.
                    </p>
                </div>
            </div>
        </div>
    </section>

<!-- Sambutan / Pesan Pimpinan -->
    <section id="sambutan" class="py-5 bg-white" style="scroll-margin-top: 72px">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <!-- Kolom Kiri: Foto Tokoh / Pimpinan -->
                <div class="col-12 col-lg-5 text-center">
                    <img src="{{ asset('img/founder.png') }}" alt="Ketua / Pembina SINERGI"
                        class="img-fluid mx-auto d-block" style="max-height: 600px; object-fit: contain" />
                </div>

                <!-- Kolom Kanan: Judul, Pesan, dan Identitas -->
                <div class="col-12 col-lg-7 text-start">
                    <h2 class="fw-bold text-dark mb-4" style="font-size: clamp(1.75rem, 2.8vw, 2.25rem)">
                        Harapan dan Komitmen Kami
                    </h2>

                    <p class="text-secondary small mb-3" style="line-height: 1.75">
                        Kepada seluruh pelajar, mentor, mitra, dan masyarakat yang mendukung langkah kami.
                    </p>

                    <p class="text-secondary small mb-3" style="line-height: 1.75">
                        Seiring perjalanan SINERGI dalam membina generasi muda, kami menyampaikan terima kasih atas semangat
                        belajar, kolaborasi, serta dedikasi seluruh anggota dalam mengembangkan solusi konversi energi dan
                        teknologi tepat guna yang aplikatif.
                    </p>

                    <p class="text-secondary small mb-3" style="line-height: 1.75">
                        Kami percaya setiap gagasan sederhana dari ruang belajar pelajar memiliki potensi besar untuk
                        memberi manfaat nyata bagi lingkungan dan masyarakat sekitar.
                    </p>

                    <p class="text-secondary small mb-3" style="line-height: 1.75">
                        Bersama para pembina, sekolah mitra, dan komunitas, SINERGI berkomitmen terus menghadirkan ruang
                        praktik yang terarah, mendorong inovasi berkelanjutan, serta menyiapkan karya yang siap diuji dan
                        dikembangkan lebih jauh.
                    </p>

                    <div class="text-secondary small mb-4" style="line-height: 1.75">
                        <p class="mb-1">Terima kasih,</p>
                        <p class="mb-1">SINERGI,</p>
                        <p class="mb-0">Sanggar Konversi Energi</p>
                    </div>

                    <div class="pt-1">
                        <div class="fw-bold text-dark" style="font-size: 0.95rem">
                            [Nama Ketua / Pembina Sanggar]
                        </div>
                        <div class="text-secondary small">
                            Ketua / Pembina SINERGI — Sanggar Konversi Energi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet Our Team -->
    <section id="tim" class="py-5" style="background-color: #ffffff; scroll-margin-top: 72px">
        <div class="container">
            <div class="mb-4 pb-2">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold">
                    Tim Kami
                </span>
                <h2 class="fw-bold hero-title text-dark mb-2">
                    Meet Our Team
                </h2>
                <p class="text-secondary mb-0">
                    Tim di balik inovasi, riset, dan kegiatan Sanggar Konversi Energi.
                </p>
            </div>

            <div class="row g-4">
                <!-- Tim Sinergi -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 rounded-1 border border-light-subtle shadow-none">
                        <div class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                            style="height: 220px">
                            <i class="bi bi-people fs-2 mb-1"></i>
                            <span class="small">Foto Tim Sinergi</span>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">

                            <h5 class="fw-bold fs-5 text-dark mb-2 text-center" style="line-height: 1.35">
                                Sinergi
                            </h5>

                            <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify;">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Sinergi
                                dalam mengembangkan inovasi di sanggar.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tim Vanguard -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 rounded-1 border border-light-subtle shadow-none">
                        <div class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                            style="height: 220px">
                            <i class="bi bi-people fs-2 mb-1"></i>
                            <span class="small">Foto Tim Vanguard</span>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">

                            <h5 class="fw-bold fs-5 text-dark mb-2 text-center" style="line-height: 1.35">
                                Vanguard
                            </h5>

                            <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify;">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Vanguard
                                dalam riset dan pengembangan proyek energi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tim Badoogi -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 rounded-1 border border-light-subtle shadow-none">
                        <div class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                            style="height: 220px">
                            <i class="bi bi-people fs-2 mb-1"></i>
                            <span class="small">Foto Tim Badoogi</span>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">

                            <h5 class="fw-bold fs-5 text-dark mb-2 text-center" style="line-height: 1.35">
                                Badoogi
                            </h5>

                            <p class="text-secondary small mb-0" style="line-height: 1.65 ; text-align: justify;">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Badoogi
                                dalam kolaborasi dan eksekusi karya.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        const navBeranda = document.getElementById("nav-beranda");
        const navTentang = document.getElementById("nav-tentang");
        const sectionTentang = document.getElementById("tentang");

        function setActiveHomeNav(target) {
            [navBeranda, navTentang].forEach((link) => {
                link.classList.remove("active");
            });
            target.classList.add("active");
        }

        navBeranda.addEventListener("click", () => setActiveHomeNav(navBeranda));
        navTentang.addEventListener("click", () => setActiveHomeNav(navTentang));

        window.addEventListener("scroll", () => {
            if (!sectionTentang) return;
            const tentangTop = sectionTentang.getBoundingClientRect().top;
            if (tentangTop <= 140) {
                setActiveHomeNav(navTentang);
            } else {
                setActiveHomeNav(navBeranda);
            }
        });
    </script>
@endpush
