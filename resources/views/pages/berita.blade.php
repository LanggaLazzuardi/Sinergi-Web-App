@extends('layouts.app')

@section('title', 'Berita - Sinergi Sanggar Konversi Energi')

@php
    $beritaUrut = collect($beritaList ?? [])
        ->sortByDesc('timestamp')
        ->values();
    $beritaUtama = $beritaUrut->first();
    $beritaLainnya = $beritaUrut->skip(1);
@endphp

@section('content')
    {{-- Section Berita --}}
    <section class="py-4 py-md-5">
        <div class="container">
            {{-- Header & Pencarian --}}
            <div class="row align-items-end justify-content-between gy-3 mb-4 pb-2 border-bottom border-light-subtle">
                <div class="col-12 col-lg-7">
                    <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-2 fw-semibold small">
                        Berita
                    </span>
                    <h1 class="fw-bold fs-4 text-dark mb-1 mt-1">
                        Berita dan Cerita Sinergi
                    </h1>
                    <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify;">
                        Ikuti kabar terbaru seputar kegiatan, inovasi, pelatihan, dan perjalanan Sanggar Konversi Energi
                        dalam mengembangkan ide menjadi karya yang bermanfaat.
                    </p>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-secondary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" id="searchBerita" class="form-control border-start-0 shadow-none"
                            placeholder="Cari berita atau topik..." aria-label="Cari berita">
                    </div>
                </div>
            </div>

            {{-- Berita Utama (Terbaru) --}}
            @if ($beritaUtama)
                <div class="mb-4 berita-item">
                    <div class="card rounded-2 border border-light-subtle shadow-none overflow-hidden">
                        <div class="row g-0 align-items-stretch">
                            <div class="col-12 col-lg-6">
                                <div class="ratio ratio-16x9 h-100 bg-body-secondary bg-opacity-50">
                                    @if (!empty($beritaUtama['gambar']))
                                        <img src="{{ asset('img/' . $beritaUtama['gambar']) }}"
                                            alt="{{ $beritaUtama['judul'] }}" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <div
                                            class="d-flex flex-column align-items-center justify-content-center text-secondary p-4">
                                            <i class="bi bi-image fs-4 mb-1"></i>
                                            <span class="small">Gambar placeholder</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12 col-lg-6 min-w-0">
                                <div class="card-body p-3 p-lg-4 h-100 d-flex flex-column justify-content-center">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span
                                            class="badge {{ $beritaUtama['badge_class'] }} fw-semibold text-uppercase rounded-1 px-2 py-1">
                                            {{ $beritaUtama['badge'] }}
                                        </span>
                                        <span class="text-secondary small">{{ $beritaUtama['tanggal'] }}</span>
                                    </div>

                                    <h2 class="fw-bold fs-5 text-dark mb-2" style="line-height: 1.35;">
                                        {{ $beritaUtama['judul'] }}
                                    </h2>

                                    <p class="text-secondary small mb-3" style="line-height: 1.6; text-align: justify;">
                                        {{ $beritaUtama['ringkasan'] }}
                                    </p>

                                    <div class="mt-auto mt-lg-0">
                                        <a href="{{ route('berita.detail', $beritaUtama['slug']) }}"
                                            class="link-primary text-decoration-none fw-medium small d-inline-flex align-items-center gap-1">
                                            <span>Baca selengkapnya</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Subjudul Jelajahi Berita --}}
            <div class="mb-3">
                <h2 class="fw-bold fs-5 text-dark mb-0">Jelajahi Berita</h2>
            </div>

            {{-- Pesan Jika Pencarian Tidak Ditemukan --}}
            <div id="emptySearchAlert" class="alert alert-light border text-center text-secondary small py-4 d-none">
                Tidak ada berita yang sesuai dengan kata kunci pencarian Anda.
            </div>

            {{-- Grid Berita Lainnya --}}
            <div class="row g-3 g-md-4">
                @foreach ($beritaLainnya as $item)
                    <div class="col-12 col-sm-6 col-lg-4 berita-item">
                        <div class="card h-100 rounded-2 border border-light-subtle shadow-none overflow-hidden">
                            <div class="ratio ratio-16x9 bg-body-secondary bg-opacity-50">
                                @if (!empty($item['gambar']))
                                    <img src="{{ asset('img/' . $item['gambar']) }}" alt="{{ $item['judul'] }}"
                                        class="w-100 h-100 object-fit-cover">
                                @else
                                    <div
                                        class="d-flex flex-column align-items-center justify-content-center text-secondary p-3">
                                        <i class="bi bi-image fs-5 mb-1"></i>
                                        <span class="small">Gambar placeholder</span>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body p-3 p-lg-4 d-flex flex-column min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span
                                        class="badge {{ $item['badge_class'] }} fw-semibold text-uppercase rounded-1 px-2 py-1">
                                        {{ $item['badge'] }}
                                    </span>
                                    <span class="text-secondary small">{{ $item['tanggal'] }}</span>
                                </div>

                                <h3 class="fw-bold fs-6 text-dark mb-2" style="line-height: 1.4;">
                                    {{ $item['judul'] }}
                                </h3>

                                <p class="text-secondary small mb-3" style="line-height: 1.55; text-align: justify;">
                                    {{ $item['ringkasan'] }}
                                </p>

                                <div class="mt-auto">
                                    <a href="{{ route('berita.detail', $item['slug']) }}"
                                        class="link-primary text-decoration-none fw-medium small d-inline-flex align-items-center gap-1">
                                        <span>Baca selengkapnya</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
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
        const searchInput = document.getElementById('searchBerita');
        const beritaItems = document.querySelectorAll('.berita-item');
        const emptyAlert = document.getElementById('emptySearchAlert');

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const keyword = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                beritaItems.forEach((item) => {
                    const match = item.textContent.toLowerCase().includes(keyword);
                    item.classList.toggle('d-none', !match);
                    if (match) visibleCount++;
                });

                if (emptyAlert) {
                    emptyAlert.classList.toggle('d-none', visibleCount > 0);
                }
            });
        }
    </script>
@endpush
