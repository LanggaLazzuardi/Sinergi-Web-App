<footer class="bg-white border-top border-light-subtle">
    <div class="container py-4 mt-4">
        <div class="row gy-4 gx-lg-5 justify-content-between">
            {{-- Kolom 1: Logo & Deskripsi Singkat --}}
            <div class="col-12 col-md-6 col-lg-3">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none text-dark mb-2"
                    href="{{ route('home') }}#beranda">
                    <img src="{{ asset('img/images.png') }}" alt="Logo SINERGI" height="48"
                        class="rounded-2 object-fit-contain flex-shrink-0">
                    <div class="lh-1">
                        <span class="fw-bold d-block fs-6">SINERGI</span>
                        <small class="text-primary fw-semibold d-block mt-1">
                            Sanggar Konversi Energi
                        </small>
                    </div>
                </a>

                <p class="text-secondary small mb-0" style="line-height: 1.65; text-align: justify;">
                    Sanggar pembelajaran konversi energi, gaya, dan inovasi untuk pelajar.
                </p>
            </div>

            {{-- Kolom 2: Kontak Resmi --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <h2 class="fw-bold text-uppercase text-dark small mb-2">
                    Kontak Resmi
                </h2>
                <ul class="list-unstyled text-secondary small d-flex flex-column gap-1 mb-0">
                    <li>
                        <a href="https://maps.app.goo.gl/2F1YrMu4Jac2hsUk9?g_st=aw" target="_blank"
                            rel="noopener noreferrer" class="link-secondary text-decoration-none">
                            Jl. Bend Jago No.53, Kemayoran, Jakarta
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/6281807523841" target="_blank" rel="noopener noreferrer"
                            class="link-secondary text-decoration-none">
                            +62-818-0752-3841
                        </a>
                    </li>
                    <li>
                        <a href="mailto:sinergikonversienergi@gmail.com" class="link-secondary text-decoration-none">
                            sinergikonversienergi@gmail.com
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 3: Sosial Media --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <h2 class="fw-bold text-uppercase text-dark small mb-2">
                    Sosial Media
                </h2>
                <ul class="list-unstyled text-secondary small d-flex flex-column gap-1 mb-0">
                    <li>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            class="link-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                            <i class="bi bi-instagram"></i>
                            <span>Instagram</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/6281807523841" target="_blank" rel="noopener noreferrer"
                            class="link-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                            <i class="bi bi-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:sinergikonversienergi@gmail.com"
                            class="link-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                            <i class="bi bi-envelope"></i>
                            <span>Email</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 4: Halaman --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <h2 class="fw-bold text-uppercase text-dark small mb-2">
                    Halaman
                </h2>
                <ul class="list-unstyled small d-flex flex-column gap-1 mb-0">
                    <li>
                        <a href="{{ route('home') }}#beranda" class="link-secondary text-decoration-none">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('inovasi') }}" class="link-secondary text-decoration-none">
                            Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pelatihan') }}" class="link-secondary text-decoration-none">
                            Pelatihan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('prestasiAlumni') }}" class="link-secondary text-decoration-none">
                            Prestasi &amp; Alumni
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Bagian Bawah Footer (Copyright) --}}
    <div class="border-top border-light-subtle">
        <div class="container py-3">
            <div
                class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary small text-center text-sm-start">
                <span>&copy; 2026 SINERGI &mdash; Sanggar Konversi Energi</span>
                <span>Semua hak dilindungi</span>
            </div>
        </div>
    </div>
</footer>
