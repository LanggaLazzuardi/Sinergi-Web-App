<nav id="mainNavbar" class="navbar navbar-expand-lg sticky-top bg-white py-2 py-lg-3 border-bottom border-light-subtle">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 py-0" style="font-size: 0.95rem"
            href="{{ route('home') }}#beranda">
            <img src="{{ asset('img/images.jpeg') }}" alt="Logo Sinergi" width="28" height="28"
                class="rounded object-fit-cover flex-shrink-0" />
            <span>Sanggar Konversi Energi</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="width: 1.25rem; height: 1.25rem"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto gap-1 gap-lg-2 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a id="nav-beranda"
                        class="nav-link rounded px-2 px-lg-3 py-1 py-lg-2 {{ request()->routeIs('home') ? 'active' : '' }}"
                        style="font-size: 12.5px; font-weight: 500" href="{{ route('home') }}#beranda">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a id="nav-tentang" class="nav-link rounded px-2 px-lg-3 py-1 py-lg-2"
                        style="font-size: 12.5px; font-weight: 500" href="{{ route('home') }}#tentang">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded px-2 px-lg-3 py-1 py-lg-2 {{ request()->routeIs('inovasi') ? 'active' : '' }}"
                        style="font-size: 12.5px; font-weight: 500" href="{{ route('inovasi') }}">
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded px-2 px-lg-3 py-1 py-lg-2 {{ request()->routeIs('berita') || request()->routeIs('berita.detail') ? 'active' : '' }}"
                        style="font-size: 12.5px; font-weight: 500" href="{{ route('berita') }}">
                        Berita
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link rounded px-2 px-lg-3 py-1 py-lg-2 {{ request()->routeIs('pelatihan') ? 'active' : '' }}"
                        style="font-size: 12.5px; font-weight: 500" href="{{ route('pelatihan') }}">
                        Pelatihan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded px-2 px-lg-3 py-1 py-lg-2 {{ request()->routeIs('prestasiAlumni') ? 'active' : '' }}"
                        style="font-size: 12.5px; font-weight: 500" href="{{ route('prestasiAlumni') }}">
                        Prestasi &amp; Alumni
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
