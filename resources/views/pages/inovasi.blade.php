@extends('layouts.app')

@section('title', 'Inovasi - Sinergi Sanggar Konversi Energi')

@php
    $inovasiList = [
        [
            'id' => 'modul-edukasi',
            'badge' => 'Daya Bumi',
            'badge_class' => 'bg-success-subtle text-success',
            'nama' => 'Modul edukasi (SI-PINTAR)',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 2.000.000 / set',
            'rating' => '5.0',
            'ulasan' => 0,
            'dilihat' => 8,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2705240143534 (2024)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' =>
                'Trainer board edukatif interaktif yang memvisualisasikan seluruh alur sistem PLTS Off-Grid.',
            'filosofi' =>
                'Logo Sipintar menyimbolkan transformasi edukasi modern dan keberlanjutan EBT melalui paduan visual buku terbuka, bohlam berfilamen "S", dan sinar penyebar ilmu.',
            'latar_belakang' =>
                'Kebutuhan pembelajaran Energi Baru Terbarukan semakin mendesak seiring transisi energi, sementara fasilitas edukasi PLTS di tingkat SMK dan pelatihan masih membutuhkan alat peraga praktik yang interaktif.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'SI-PINTAR adalah trainer board edukatif interaktif yang memvisualisasikan seluruh alur sistem PLTS Off-Grid serta mensimulasikan perubahan energi matahari menjadi arus DC dan AC untuk mengoperasikan beban kelistrikan sehari-hari.',
        ],
        [
            'id' => 'genset-solar-panel',
            'badge' => 'Daya Bumi',
            'badge_class' => 'bg-success-subtle text-success',
            'nama' => 'Genset solar panel (GENSOL)',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 5.000.000 / pcs',
            'rating' => '5.0',
            'ulasan' => 0,
            'dilihat' => 9,
            'tanggal' => '21 Agustus 2026',
            'nib' => '1408250054333 (2025)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' =>
                'Generator listrik portabel bertenaga surya berbentuk troli lipat dengan keluaran AC 220 V dan DC 12 V.',
            'filosofi' =>
                'GENSOL berasal dari GENset dan SOLar Panel dengan huruf "O" menyerupai matahari terbit yang melambangkan transisi energi bersih tanpa bahan bakar.',
            'latar_belakang' =>
                'Pengemudi ojek daring dan pelaku UMKM kerap kesulitan mengisi daya di titik yang jauh dari sumber listrik, sementara genset bensin cenderung boros, bising, dan berasap.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'Generator listrik portabel bertenaga surya berbentuk troli lipat. Terdiri atas 4 panel 20 WP, baterai lithium-ion, SCC 30 A, dan inverter pure sine wave 1000 W (terlipat 60x60 cm, terbuka 150x150 cm).',
        ],
        [
            'id' => 'teksikar',
            'badge' => 'Daya Bumi',
            'badge_class' => 'bg-success-subtle text-success',
            'nama' => 'TEKSIKAR',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 5.000.000 – Rp 5.500.000 / paket',
            'rating' => '5.0',
            'ulasan' => 0,
            'dilihat' => 14,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2806260025923 (2026)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' =>
                'Alat deteksi dan peringatan dini kebakaran berbasis IoT dengan catu daya solar panel mandiri.',
            'filosofi' =>
                'Logo TEKSIKAR dirancang minimalis, modern, dan fungsional untuk merepresentasikan integrasi teknologi deteksi dini, konektivitas IoT, serta keberlanjutan energi.',
            'latar_belakang' =>
                'Permukiman padat rentan kebakaran akibat jarak bangunan yang berdekatan, korsleting listrik, kebocoran LPG, dan kelalaian penggunaan api.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'TEKSIKAR adalah alat deteksi dan peringatan dini kebakaran berbasis IoT. Sensor mendeteksi indikasi bahaya, lalu ESP32 memproses data dan mengaktifkan sirine serta mengirim notifikasi Telegram menggunakan solar panel sebagai sumber energi mandiri.',
        ],
        [
            'id' => 'blackmold-remover',
            'badge' => 'Sehat & Peduli',
            'badge_class' => 'bg-primary-subtle text-primary',
            'nama' => 'Blackmold Remover',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 45.000 – Rp 50.000 / pcs',
            'rating' => '5.0',
            'ulasan' => 2,
            'dilihat' => 91,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2806260024865 (2026)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' =>
                'Cairan pembersih khusus untuk membasmi jamur hitam (black mold) dan lumut pada dinding, plafon, serta nat keramik.',
            'filosofi' =>
                'Menghadirkan solusi perawatan rumah yang praktis dan efektif agar hunian tetap sehat bebas ancaman spora jamur.',
            'latar_belakang' =>
                'Tingginya kelembapan udara membuat dinding dan plafon rumah mudah ditumbuhi jamur hitam yang merusak tampilan sekaligus berisiko bagi pernapasan.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'Blackmold Remover adalah cairan pembersih khusus untuk membasmi jamur hitam (black mold) dan lumut hingga ke akar pada dinding, plafon, serta nat keramik.',
        ],
        [
            'id' => 'batire',
            'badge' => 'Kriya Kreatif',
            'badge_class' => 'bg-warning-subtle text-warning-emphasis',
            'nama' => 'Batik Renewable Energy (BATIRE)',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 250.000 / pcs',
            'rating' => '5.0',
            'ulasan' => 1,
            'dilihat' => 149,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2806260024965 (2026)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' =>
                'Produk fashion berupa kain atau pakaian bermotif batik yang mengangkat tema energi terbarukan.',
            'filosofi' =>
                'BATIRE melambangkan perpaduan budaya Indonesia dengan energi terbarukan dan teknologi modern secara berkelanjutan.',
            'latar_belakang' =>
                'Berangkat dari gagasan agar motif batik tidak hanya bernilai tradisi, tetapi juga membawa pesan edukasi tentang energi bersih dan pelestarian lingkungan.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'BATIRE (Batik Renewable Energy) merupakan produk fashion berupa kain atau pakaian bermotif batik yang mengangkat tema energi terbarukan dengan memadukan motif tradisional dan simbol energi terbarukan.',
        ],
        [
            'id' => 'poc-enceng-gondok',
            'badge' => 'Tani & Pangan',
            'badge_class' => 'bg-info-subtle text-info-emphasis',
            'nama' => 'POC (Pupuk Organik Cair) Enceng Gondok',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 35.000 – Rp 49.999 / liter',
            'rating' => '5.0',
            'ulasan' => 2,
            'dilihat' => 77,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2806260024865 (2026)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' =>
                'Pupuk organik cair berbahan dasar tanaman enceng gondok hasil fermentasi untuk nutrisi tanaman.',
            'filosofi' =>
                'Enceng gondok sebagai simbol utama menggambarkan prinsip mengubah gulma atau permasalahan perairan menjadi bahan bermanfaat bagi pertanian.',
            'latar_belakang' =>
                'Pertumbuhan enceng gondok yang cepat kerap menutup permukaan perairan dan mengganggu ekosistem, sehingga diolah menjadi produk ramah lingkungan.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'POC Enceng Gondok merupakan produk pupuk cair berbahan dasar tanaman enceng gondok yang diolah melalui proses fermentasi sehingga dapat dimanfaatkan sebagai sumber bahan organik untuk tanaman.',
        ],
        [
            'id' => 'gedebog-pisang',
            'badge' => 'Tani & Pangan',
            'badge_class' => 'bg-info-subtle text-info-emphasis',
            'nama' => 'Keripik Gedebog Pisang',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 15.000 – Rp 20.000 / pcs',
            'rating' => '5.0',
            'ulasan' => 0,
            'dilihat' => 4,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2804240449978 (2024)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' => 'Camilan renyah dan gurih yang diolah dari gedebog pisang pascapanen.',
            'filosofi' => 'Melambangkan pemanfaatan limbah gedebog pisang dengan nuansa hangat dan berkelanjutan.',
            'latar_belakang' =>
                'Gedebog pisang sering kali menjadi limbah setelah pohon dipanen, sehingga diolah menjadi camilan bernilai tambah sekaligus mengurangi limbah.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'Keripik Gedebog Pisang merupakan camilan yang dibuat dari gedebog pisang yang diolah hingga menjadi renyah dan gurih.',
        ],
        [
            'id' => 'badogi',
            'badge' => 'Tani & Pangan',
            'badge_class' => 'bg-info-subtle text-info-emphasis',
            'nama' => 'Badogi (Brownies Mocaf)',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 13.000 – Rp 20.000 / pcs',
            'rating' => '5.0',
            'ulasan' => 0,
            'dilihat' => 12,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2404240074228 (2024)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' => 'Inovasi brownies bebas gluten menggunakan tepung mocaf dan substitusi pemanis alami.',
            'filosofi' => 'Mengusung semangat camilan nikmat tanpa khawatir kandungan gula berlebih maupun gluten.',
            'latar_belakang' =>
                'Meningkatnya kesadaran gaya hidup sehat mendorong kebutuhan camilan alternatif yang tetap lezat, lembut, dan ramah dikonsumsi.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'Inovasi brownies bebas gluten (gluten-free) menggunakan tepung mocaf dan substitusi pemanis alami yang tetap mempertahankan cita rasa brownies yang enak dan lembut.',
        ],
        [
            'id' => 'kurtelas',
            'badge' => 'Tani & Pangan',
            'badge_class' => 'bg-info-subtle text-info-emphasis',
            'nama' => 'Kurtelas (Kerupuk Telur Asin)',
            'instansi' => 'SMKN 54 JAKARTA',
            'harga' => 'Rp 5.000 – Rp 15.000',
            'rating' => '5.0',
            'ulasan' => 0,
            'dilihat' => 17,
            'tanggal' => '21 Agustus 2026',
            'nib' => '2904240449978 (2024)',
            'gambar' => null,
            'logo' => null,
            'ringkasan' => 'Kerupuk telur asin dengan tekstur renyah dan rasa gurih khas dalam kemasan praktis.',
            'filosofi' =>
                'Gabungan "Kur" (Kerupuk) dan "Telas" (Telur Asin) yang memadukan camilan tradisional dengan cita rasa modern.',
            'latar_belakang' =>
                'Hadir untuk memenuhi minat camilan praktis, gurih, dan terjangkau sekaligus meningkatkan nilai jual kerupuk.',
            'tim' => 'Tim SMKN 54 JAKARTA (Guru Pembimbing & Siswa)',
            'deskripsi' =>
                'Kurtelas adalah kerupuk telur asin dengan tekstur renyah dan rasa gurih yang khas, dikemas praktis sehingga mudah dibawa dan disimpan.',
        ],
    ];
@endphp

@section('content')
    <!-- Section Inovasi -->
    <section class="py-5">
        <div class="container">
            <div class="mb-4 pb-2">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold">
                    Produk Inovasi
                </span>
                <h1 class="fw-bold hero-title text-dark mb-2">
                    Produk inovasi karya &amp; binaan
                </h1>
                <p class="text-secondary mb-0">
                    Katalog karya inovasi mulai dari energi terbarukan, kesehatan, kriya, hingga pangan olahan.
                </p>
            </div>

            <!-- Filter Kategori -->
            <div class="d-flex flex-wrap gap-2 mb-4" id="filterKategori">
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 filter-btn" data-category="Semua">
                    Semua
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 filter-btn"
                    data-category="Daya Bumi">
                    Daya Bumi
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 filter-btn"
                    data-category="Sehat & Peduli">
                    Sehat &amp; Peduli
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 filter-btn"
                    data-category="Kriya Kreatif">
                    Kriya Kreatif
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 filter-btn"
                    data-category="Tani & Pangan">
                    Tani &amp; Pangan
                </button>
            </div>

            <!-- Grid Produk Inovasi -->
            <div class="row g-4" id="gridInovasi">
                @foreach ($inovasiList as $item)
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3 inovasi-card-item" data-category="{{ $item['badge'] }}">
                        <div class="card h-100 rounded-1 border border-light-subtle shadow-none">
                            <div class="position-relative">
                                @if (!empty($item['gambar']))
                                    <img src="{{ asset('img/' . $item['gambar']) }}" alt="{{ $item['nama'] }}"
                                        class="w-100 object-fit-cover" style="height: 200px" />
                                @else
                                    <div class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                                        style="height: 200px">
                                        <i class="bi bi-image fs-2 mb-1"></i>
                                        <span class="small">Gambar placeholder</span>
                                    </div>
                                @endif

                                <span
                                    class="badge rounded-pill {{ $item['badge_class'] }} position-absolute top-0 start-0 m-3 px-3 py-2 fw-semibold shadow-sm">
                                    {{ $item['badge'] }}
                                </span>
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold fs-6 text-dark mb-1">
                                    {{ $item['nama'] }}
                                </h5>

                                <div class="text-secondary small mb-2 d-flex align-items-center gap-1">
                                    <i class="bi bi-building"></i>
                                    <span>{{ $item['instansi'] }}</span>
                                </div>

                                <div class="fw-bold text-primary mb-3" style="font-size: 0.95rem">
                                    {{ $item['harga'] }}
                                </div>

                                <p class="text-secondary small mb-3" style="line-height: 1.55">
                                    {{ $item['ringkasan'] }}
                                </p>

                                <div
                                    class="d-flex align-items-center justify-content-between text-secondary small mb-3 pt-2 border-top border-light-subtle">
                                    <span>
                                        <i class="bi bi-star-fill text-warning me-1"></i>
                                        <strong class="text-dark">{{ $item['rating'] }}</strong>
                                        ({{ $item['ulasan'] }})
                                    </span>
                                    <span>
                                        <i class="bi bi-eye me-1"></i>{{ $item['dilihat'] }}
                                    </span>
                                </div>

                                <div class="mt-auto">
                                    <button type="button"
                                        class="btn btn-outline-primary btn-sm w-100 fw-medium py-2 rounded-2 d-inline-flex align-items-center justify-content-center gap-1"
                                        data-bs-toggle="modal" data-bs-target="#modal-{{ $item['id'] }}">
                                        <span>Lihat Detail</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Modal Detail Produk (Layout 2 Kolom) -->
    @foreach ($inovasiList as $item)
        <div class="modal fade" id="modal-{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
                <div class="modal-content rounded-4 border-0 shadow overflow-hidden">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h6 class="modal-title fw-semibold text-secondary small">Detail Produk Inovasi</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-4 p-lg-5">
                        <div class="row g-4 g-lg-5">
                            <!-- Kolom Kiri: Gambar Utama, Thumbnail, dan Deskripsi -->
                            <div class="col-12 col-lg-5">
                                <div class="rounded-3 overflow-hidden border border-light-subtle mb-3">
                                    @if (!empty($item['gambar']))
                                        <img id="main-img-{{ $item['id'] }}" src="{{ asset('img/' . $item['gambar']) }}"
                                            alt="{{ $item['nama'] }}" class="w-100 object-fit-cover"
                                            style="height: 360px" />
                                    @else
                                        <div id="main-placeholder-{{ $item['id'] }}"
                                            class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                                            style="height: 360px">
                                            <i class="bi bi-image fs-1 mb-2"></i>
                                            <span class="small">Foto Produk Utama</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Thumbnail Galeri Kecil -->
                                <div class="d-flex gap-2 mb-4">
                                    @for ($i = 0; $i < 3; $i++)
                                        <button type="button"
                                            class="p-0 rounded-2 overflow-hidden border {{ $i === 0 ? 'border-primary border-2' : 'border-light-subtle' }} bg-body-secondary bg-opacity-50 d-flex align-items-center justify-content-center text-secondary thumb-btn"
                                            data-target-modal="{{ $item['id'] }}" style="width: 64px; height: 64px"
                                            aria-label="Thumbnail {{ $i + 1 }}">
                                            @if (!empty($item['gambar']))
                                                <img src="{{ asset('img/' . $item['gambar']) }}"
                                                    alt="Thumbnail {{ $item['nama'] }}"
                                                    class="w-100 h-100 object-fit-cover" />
                                            @else
                                                <i class="bi bi-image small"></i>
                                            @endif
                                        </button>
                                    @endfor
                                </div>

                                <!-- Deskripsi -->
                                <div>
                                    <h6 class="fw-bold text-dark mb-2">Deskripsi</h6>
                                    <p class="text-secondary small mb-0" style="line-height: 1.7">
                                        {{ $item['deskripsi'] }}
                                    </p>
                                </div>
                            </div>

                            <!-- Kolom Kanan: Logo + Info Utama, Filosofi Logo, Latar Belakang, Tim -->
                            <div class="col-12 col-lg-7">
                                <div class="d-flex align-items-start gap-3 mb-4 pb-3 border-bottom border-light-subtle">
                                    <div class="rounded-3 border border-light-subtle bg-white d-flex align-items-center justify-content-center flex-shrink-0 p-2"
                                        style="width: 84px; height: 84px">
                                        @if (!empty($item['logo']))
                                            <img src="{{ asset('img/' . $item['logo']) }}" alt="Logo {{ $item['nama'] }}"
                                                class="img-fluid object-fit-contain" />
                                        @else
                                            <i class="bi bi-lightning-charge text-primary fs-3"></i>
                                        @endif
                                    </div>

                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                            <span
                                                class="badge rounded-pill {{ $item['badge_class'] }} px-3 py-1 fw-semibold">
                                                {{ $item['badge'] }}
                                            </span>
                                            <span
                                                class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-medium">
                                                <i class="bi bi-check-circle me-1"></i>Terverifikasi
                                            </span>
                                        </div>

                                        <h3 class="fw-bold text-dark mb-1">{{ $item['nama'] }}</h3>
                                        <div class="fw-bold text-primary fs-5 mb-2">{{ $item['harga'] }}</div>

                                        <div class="text-secondary small mb-1">
                                            {{ $item['tanggal'] }} &bull; <i
                                                class="bi bi-eye me-1"></i>{{ $item['dilihat'] }} kali
                                        </div>
                                        <div class="text-secondary small">
                                            <strong class="text-dark">NIB:</strong> {{ $item['nib'] }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Filosofi Logo -->
                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark mb-2">Filosofi Logo</h6>
                                    <p class="text-secondary small mb-0" style="line-height: 1.7">
                                        {{ $item['filosofi'] }}
                                    </p>
                                </div>

                                <!-- Latar Belakang -->
                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark mb-2">Latar Belakang</h6>
                                    <p class="text-secondary small mb-0" style="line-height: 1.7">
                                        {{ $item['latar_belakang'] }}
                                    </p>
                                </div>

                                <!-- Tim Pengembang -->
                                <div>
                                    <h6 class="fw-bold text-dark mb-2">Tim {{ $item['instansi'] }}</h6>
                                    <p class="text-secondary small mb-0" style="line-height: 1.7">
                                        {{ $item['tim'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Modal: Instagram & WhatsApp -->
                    <div
                        class="modal-footer border-top border-light-subtle px-4 px-lg-5 py-3 d-flex justify-content-between flex-wrap gap-2">
                        <a href="#" target="_blank"
                            class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-2 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-instagram"></i>
                            <span>Instagram</span>
                        </a>

                        <div class="d-flex gap-2">
                            <a href="https://wa.me/6281807523841?text={{ urlencode('Halo, saya tertarik dengan produk inovasi: ' . $item['nama']) }}"
                                target="_blank"
                                class="btn btn-outline-success btn-sm px-3 py-2 rounded-2 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-whatsapp"></i>
                                <span>Hubungi via WhatsApp</span>
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm px-3 py-2 rounded-2"
                                data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

     <!-- Get To Know Our Brand! -->
    <section id="tim" class="py-5" style="background-color: #ffffff; scroll-margin-top: 72px">
        <div class="container">
            <div class="mb-4 pb-2">
                <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold">
                    Our Brand
                </span>
                <h2 class="fw-bold hero-title text-dark mb-2">
                    Get To Know Our Brand
                </h2>
                <p class="text-secondary mb-0">
                    Brand yang kita kembangkan di Sanggar Konversi Energi.
                </p>
            </div>

            <div class="row g-4">
                <!-- Badoogi -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 rounded-1 border border-light-subtle shadow-none 
                    justify-content-center align-items-center">

                        <div style= "height: 330px; overflow: hidden;">
                            <img src="{{ asset('img/logoBadoogi.jpeg') }}"
                            alt="Logo Badoogi" 
                            class="rounded-cirle"
                            style="width: 330px; height: 330px; object-fit: cover;">
                        </div>

                    
                        <div class="card-body p-4 d-flex flex-column">

                            <h5 class="fw-bold fs-5 text-dark mb-2 text-center" style="line-height: 1.35">
                                Badoogi
                            </h5>

                            <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify;">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Vanguard
                                dalam riset dan pengembangan proyek energi.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Green Vanguard -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 rounded-1 border border-light-subtle shadow-none 
                    justify-content-center align-items-center">

                        <div style= "height: 330px; overflow: hidden;">
                            <img src="{{ asset('img/logoGV.png') }}"
                            alt="Logo Green Vanguard" 
                            class="rounded-cirle"
                            style="width: 330px; height: 330px; object-fit: cover;">
                        </div>

                        <div class="card-body p-4 d-flex flex-column">

                            <h5 class="fw-bold fs-5 text-dark mb-2 text-center" style="line-height: 1.35">
                                Green Vanguard
                            </h5>

                            <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify;">
                                Deskripsi singkat peran, fokus bidang, atau anggota tim Vanguard
                                dalam riset dan pengembangan proyek energi.
                            </p>
                        </div>


                    </div>
                </div>

                <!-- Badoogi -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 rounded-1 border border-light-subtle shadow-none 
                    justify-content-center align-items-center">

                        <div style= "height: 330px; overflow: hidden;">
                            <img src="{{ asset('img/logoBadoogi.jpeg') }}"
                            alt="Logo Badoogi" 
                            class="rounded-cirle"
                            style="width: 330px; height: 330px; object-fit: cover;">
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
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        const filterButtons = document.querySelectorAll(".filter-btn");
        const inovasiCards = document.querySelectorAll(".inovasi-card-item");

        filterButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const selectedCategory = btn.dataset.category;

                filterButtons.forEach((b) => {
                    b.classList.remove("btn-primary");
                    b.classList.add("btn-outline-secondary");
                });
                btn.classList.remove("btn-outline-secondary");
                btn.classList.add("btn-primary");

                inovasiCards.forEach((card) => {
                    const cardCategory = card.dataset.category;
                    const match = selectedCategory === "Semua" || cardCategory === selectedCategory;
                    card.classList.toggle("d-none", !match);
                });
            });
        });

        document.querySelectorAll(".thumb-btn").forEach((thumb) => {
            thumb.addEventListener("click", () => {
                const modalId = thumb.dataset.targetModal;
                const modalEl = document.getElementById("modal-" + modalId);
                if (!modalEl) return;

                modalEl.querySelectorAll(".thumb-btn").forEach((btn) => {
                    btn.classList.remove("border-primary", "border-2");
                    btn.classList.add("border-light-subtle");
                });
                thumb.classList.remove("border-light-subtle");
                thumb.classList.add("border-primary", "border-2");

                const thumbImg = thumb.querySelector("img");
                const mainImg = document.getElementById("main-img-" + modalId);
                if (thumbImg && mainImg) {
                    mainImg.src = thumbImg.src;
                }
            });
        });
    </script>
@endpush
