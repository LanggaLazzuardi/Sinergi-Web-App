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

    <!-- Meet Our Team -->
    <section id="tentang" class="py-5" style="background-color: #3e4246; scroll-margin-top: 72px">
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
