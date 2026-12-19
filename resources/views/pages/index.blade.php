@extends('layouts.app')

@section('title', 'Beranda - Sanggar Konversi Energi')

@section('content')
    {{-- Hero Section --}}
    <section id="beranda" class="py-4 py-md-5" style="scroll-margin-top: 72px;">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-12 col-lg-6 order-2 order-lg-1 text-start">
                    <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold small">
                        Sanggar Konversi Energi
                    </span>

                    <h1 class="fw-bold fs-3 text-dark mb-2" style="line-height: 1.3;">
                        Wadah Pelajar Berinovasi untuk Energi &amp; Masa Depan Berkelanjutan.
                    </h1>

                    <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify;">
                        SINERGI membimbing generasi muda mengubah ide kreatif menjadi produk teknologi tepat guna
                        dan energi terbarukan—mulai dari riset, pelatihan wirausaha, kompetisi nasional, hingga
                        proyek sosial berdampak nyata.
                    </p>

                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-start">
                        <a href="{{ route('inovasi') }}" class="btn btn-warning btn-sm fw-semibold px-3 py-2">
                            Jelajahi Inovasi
                        </a>
                        <a href="{{ route('pelatihan') }}" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2">
                            Daftar Pelatihan
                        </a>
                    </div>
                </div>

                <div class="col-12 col-lg-6 order-1 order-lg-2">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm bg-body-secondary">
                        <img src="{{ asset('img/jia.jpeg') }}" class="w-100 h-100 object-fit-cover"
                            alt="Kegiatan Sanggar Konversi Energi">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang Sanggar --}}
    <section id="tentang" class="py-4 py-md-5" style="background-color: #f2f8ff; scroll-margin-top: 72px;">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-12 col-lg-5 text-start">
                    <span class="badge rounded-pill text-success bg-success-subtle px-3 py-2 mb-2 fw-semibold small">
                        Tentang Sanggar
                    </span>

                    <h2 class="fw-bold fs-4 text-dark mb-3" style="line-height: 1.3;">
                        Ruang kecil untuk gagasan energi yang besar.
                    </h2>

                    <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify;">
                        SINERGI adalah wadah belajar dan berkarya bagi pelajar untuk mengembangkan solusi energi
                        terbarukan serta teknologi tepat guna secara aplikatif. Dari perancangan prototipe hingga
                        pemanfaatan limbah dan sistem pintar, setiap gagasan diarahkan agar dapat diuji dan
                        diterapkan langsung.
                    </p>

                    <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify;">
                        Didampingi mentor berpengalaman, peserta tidak hanya mengasah keterampilan teknis dan
                        kewirausahaan, tetapi juga dipersiapkan untuk menembus kompetisi, pameran karya, proyek
                        sosial, hingga akses permodalan.
                    </p>
                </div>

                <div class="col-12 col-lg-7">
                    @php
                        $pillars = [
                            [
                                'icon' => 'bi-lightning-charge-fill',
                                'tone' => 'primary',
                                'title' => 'Pelatihan & Praktik Energi',
                                'desc' =>
                                    'Belajar langsung merakit, menguji, dan mengembangkan inovasi energi terbarukan serta alat tepat guna melalui sesi pelatihan terarah.',
                            ],
                            [
                                'icon' => 'bi-trophy-fill',
                                'tone' => 'success',
                                'title' => 'Coaching, Lomba & Pameran',
                                'desc' =>
                                    'Pendampingan intensif untuk mematangkan karya agar siap ditampilkan dalam pameran inovasi maupun ajang perlombaan.',
                            ],
                            [
                                'icon' => 'bi-rocket-takeoff-fill',
                                'tone' => 'warning',
                                'title' => 'Sosial Project & Permodalan',
                                'desc' =>
                                    'Mendorong inovasi berkelanjutan yang memberi manfaat bagi masyarakat sekaligus membuka peluang pengembangan dan permodalan usaha.',
                            ],
                        ];
                    @endphp

                    <div class="d-flex flex-column gap-2 gap-md-3">
                        @foreach ($pillars as $pillar)
                            @php
                                $toneClass =
                                    $pillar['tone'] === 'warning'
                                        ? 'bg-warning-subtle text-warning-emphasis'
                                        : "bg-{$pillar['tone']}-subtle text-{$pillar['tone']}";
                            @endphp
                            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0 {{ $toneClass }}"
                                        style="width: 40px; height: 40px;">
                                        <i class="bi {{ $pillar['icon'] }} fs-6"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="fs-6 fw-bold text-dark mb-1">{{ $pillar['title'] }}</h3>
                                        <p class="text-secondary small mb-0" style="line-height: 1.5; text-align: justify;">
                                            {{ $pillar['desc'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Recap Organisasi --}}
    <section id="recap" class="py-4 py-md-5 bg-white">
        <div class="container">
            @php
                $stats = [
                    [
                        'eyebrow' => 'Total Partisipan',
                        'value' => '200+',
                        'label' => 'Pelajar Aktif',
                        'desc' => 'Total pelajar yang telah bergabung dan mengikuti pembinaan di sanggar.',
                    ],
                    [
                        'eyebrow' => 'Total Kegiatan',
                        'value' => '60+',
                        'label' => 'Program & Event',
                        'desc' => 'Total pelatihan, workshop, pameran, dan proyek sosial yang terlaksana.',
                    ],
                    [
                        'eyebrow' => 'Produk Inovasi',
                        'value' => '15',
                        'label' => 'Karya Teruji',
                        'desc' => 'Total prototipe teknologi tepat guna dan energi terbarukan karya tim.',
                    ],
                ];
            @endphp

            <div class="row g-3 g-md-4">
                @foreach ($stats as $stat)
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="h-100 border border-light-subtle rounded-3 p-3 p-lg-4 bg-white">
                            <div class="text-primary fw-bold text-uppercase small mb-2">
                                {{ $stat['eyebrow'] }}
                            </div>
                            <div class="text-dark fw-semibold fs-2 fs-lg-1 lh-1 mb-1">{{ $stat['value'] }}</div>
                            <div class="text-dark fw-medium fs-6 fs-md-5 mb-2">{{ $stat['label'] }}</div>
                            <p class="text-secondary small mb-0" style="line-height: 1.55; text-align: justify;">
                                {{ $stat['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    <section id="sambutan" class="py-4 py-md-5 bg-white" style="scroll-margin-top: 72px;">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-12 col-lg-5">
                    <div class="overflow-hidden rounded-3 bg-white ">
                        <img src="{{ asset('img/founder.png') }}" alt="Ketua / Pembina SINERGI"
                            class="d-block w-100 object-fit-cover" style="max-height: 480px; object-position: top;"
                            loading="lazy">
                    </div>
                </div>

                <div class="col-12 col-lg-7 text-start min-w-0">
                    <h2 class="fw-bold fs-4 text-dark mb-3">
                        Harapan dan Komitmen Kami.
                    </h2>

                    <p class="text-secondary small mb-2" style="line-height: 1.65; text-align: justify;">
                        Kepada seluruh pelajar, mentor, mitra, dan masyarakat yang mendukung langkah kami.
                    </p>

                    <p class="text-secondary small mb-2" style="line-height: 1.65; text-align: justify;">
                        Seiring perjalanan SINERGI dalam membina generasi muda, kami menyampaikan terima kasih atas
                        semangat belajar, kolaborasi, serta dedikasi seluruh anggota dalam mengembangkan solusi konversi
                        energi dan teknologi tepat guna yang aplikatif.
                    </p>

                    <p class="text-secondary small mb-2" style="line-height: 1.65; text-align: justify;">
                        Kami percaya setiap gagasan sederhana dari ruang belajar pelajar memiliki potensi besar untuk
                        memberi manfaat nyata bagi lingkungan dan masyarakat sekitar.
                    </p>

                    <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify;">
                        Bersama para pembina, sekolah mitra, dan komunitas, SINERGI berkomitmen terus menghadirkan ruang
                        praktik yang terarah, mendorong inovasi berkelanjutan, serta menyiapkan karya yang siap diuji dan
                        dikembangkan lebih jauh.
                    </p>

                    <div class="text-secondary small mb-3" style="line-height: 1.65;">
                        <p class="mb-0">Terima kasih,</p>
                        <p class="mb-0">SINERGI,</p>
                        <p class="mb-0">Sanggar Konversi Energi</p>
                    </div>

                    <div class="pt-2 border-top border-light-subtle">
                        <div class="fw-bold text-dark small">[Nama Ketua / Pembina Sanggar]</div>
                        <div class="text-secondary small">
                            Ketua / Pembina SINERGI — Sanggar Konversi Energi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- Meet Our Team --}}
    <section id="tim" class="py-4 py-md-5 bg-white" style="scroll-margin-top: 72px;">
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

            @php
                $teams = [
                    [
                        'name' => 'Sinergi',
                        'placeholder' => 'Foto Tim Sinergi',
                        'desc' =>
                            'Deskripsi singkat peran, fokus bidang, atau anggota tim Sinergi dalam mengembangkan inovasi di sanggar.',
                    ],
                    [
                        'name' => 'Vanguard',
                        'placeholder' => 'Foto Tim Vanguard',
                        'desc' =>
                            'Deskripsi singkat peran, fokus bidang, atau anggota tim Vanguard dalam riset dan pengembangan proyek energi.',
                    ],
                    [
                        'name' => 'Badoogi',
                        'placeholder' => 'Foto Tim Badoogi',
                        'desc' =>
                            'Deskripsi singkat peran, fokus bidang, atau anggota tim Badoogi dalam kolaborasi dan eksekusi karya.',
                    ],
                ];
            @endphp

            <div class="row g-3 g-md-4">
                @foreach ($teams as $team)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 rounded-3 border-0 shadow-sm bg-white overflow-hidden">
                            <div class="ratio ratio-16x9 bg-body-secondary bg-opacity-50">
                                <div
                                    class="d-flex flex-column align-items-center justify-content-center text-secondary p-3">
                                    <i class="bi bi-people fs-4 mb-1"></i>
                                    <span class="small text-center">{{ $team['placeholder'] }}</span>
                                </div>
                            </div>

                            <div class="card-body p-3 p-lg-4 d-flex flex-column">
                                <h3 class="fs-6 fw-bold text-dark mb-2">{{ $team['name'] }}</h3>
                                <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify;">
                                    {{ $team['desc'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const navBeranda = document.getElementById('nav-beranda');
            const navTentang = document.getElementById('nav-tentang');
            const sectionTentang = document.getElementById('tentang');

            if (!navBeranda || !navTentang || !sectionTentang) return;

            const navItems = [navBeranda, navTentang];

            const setActiveHomeNav = (target) => {
                navItems.forEach((link) => link.classList.remove('active'));
                target.classList.add('active');
            };

            navBeranda.addEventListener('click', () => setActiveHomeNav(navBeranda));
            navTentang.addEventListener('click', () => setActiveHomeNav(navTentang));

            let ticking = false;
            window.addEventListener('scroll', () => {
                if (ticking) return;
                ticking = true;

                window.requestAnimationFrame(() => {
                    const isPastTentang = sectionTentang.getBoundingClientRect().top <= 140;
                    setActiveHomeNav(isPastTentang ? navTentang : navBeranda);
                    ticking = false;
                });
            }, {
                passive: true
            });
        })();
    </script>
@endpush
