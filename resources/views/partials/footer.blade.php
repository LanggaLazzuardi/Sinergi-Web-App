<footer class="bg-white border-top border-light-subtle">
    <div class="container py-3 mt-4">
        <div class="row gy-4 gx-lg-5 justify-content-between">
            <!-- Kolom 1: Logo & Deskripsi Singkat -->
            <div class="col-12 col-md-6 col-lg-3">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none text-dark mb-3"
                    href="{{ route('home') }}#beranda">
                    <img src="{{ asset('img/images.jpeg') }}" alt="Logo SINERGI" width="36" height="36"
                        class="rounded object-fit-cover flex-shrink-0" />
                    <div class="lh-1">
                        <span class="fw-bold d-block fs-5" style="letter-spacing: 0.12em">
                            SINERGI
                        </span>
                        <small class="text-primary fw-semibold d-block mt-1"
                            style="font-size: 9px; letter-spacing: 0.14em">
                            SANGGAR KONVERSI ENERGI
                        </small>
                    </div>
                </a>

                <p class="text-secondary small mb-0 pe-lg-4" style="line-height: 1.7">
                    Sanggar pembelajaran konversi energi, gaya, dan inovasi untuk pelajar.
                </p>
            </div>

            <!-- Kolom 2: Kontak Resmi -->
            <div class="col-12 col-sm-6 col-lg-3">
                <h6 class="fw-bold text-uppercase text-dark mb-3" style="font-size: 12px; letter-spacing: 0.08em">
                    Kontak Resmi
                </h6>
                <ul class="list-unstyled text-secondary small d-flex flex-column gap-1 mb-0">
                    <li>[Alamat lengkap sanggar]</li>
                    <li>[Nomor telepon sanggar]</li>
                    <li>
                        <a href="mailto:sinergikonversienergi@gmail.com" class="text-secondary text-decoration-none">
                            sinergikonversienergi@gmail.com
                        </a>
                    </li>
                </ul>
            </div>


            <!-- Kolom 3 : Sosial Media -->
            <div class="col-12 col-sm-6 col-lg-3">
                <h6 class="fw-bold text-uppercase text-dark mb-3" style="font-size: 12px; letter-spacing: 0.08em">
                    SOSIAL MEDIA
                </h6>
                <ul class="list-unstyled text-secondary small d-flex flex-column gap-1 mb-0">
                    <li>
                        <a href="" class="text-secondary text-decoration-none">

                            [Alamat lengkap sanggar]
                    </li>

                    <li>
                        <a href="link wa" class="text-secondary text-decoration-none">

                            [Nomor telepon sanggar]
                    </li>
                    <li>
                        <a href="mailto:sinergikonversienergi@gmail.com" class="text-secondary text-decoration-none">
                            sinergikonversienergi@gmail.com
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Halaman -->
            <div class="col-12 col-sm-6 col-lg-3">
                <h6 class="fw-bold text-uppercase text-dark mb-3" style="font-size: 12px; letter-spacing: 0.08em">
                    Halaman
                </h6>
                <ul class="list-unstyled small d-flex flex-column gap-1 mb-0">
                    <li>
                        <a href="{{ route('home') }}#beranda" class="text-secondary text-decoration-none">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('inovasi') }}" class="text-secondary text-decoration-none">
                            Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pelatihan') }}" class="text-secondary text-decoration-none">
                            Pelatihan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('prestasiAlumni') }}" class="text-secondary text-decoration-none">
                            Prestasi &amp; Alumni
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah Footer (Copyright) -->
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
