@extends('layouts.app')

@section('title', 'Berita - Sinergi Sanggar Konversi Energi')

@php
  $beritaUrut = collect($beritaList ?? [])->sortByDesc('timestamp')->values();
  $beritaUtama = $beritaUrut->first();
  $beritaLainnya = $beritaUrut->skip(1);
@endphp

@section('content')
  <!-- Section Berita -->
  <section class="py-5">
    <div class="container">
      <!-- Pencarian -->
      <div class="row align-items-end justify-content-between gy-3 mb-4 pb-2">
        <div class="col-lg-7">
          <span
            class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold"
          >
            Berita
          </span>
          <h1 class="fw-bold hero-title text-dark mb-2">
            Berita dan Cerita Sinergi
          </h1>
          <p class="text-secondary mb-0">
            Ikuti kabar terbaru seputar kegiatan, inovasi, pelatihan, dan
            perjalanan Sanggar Konversi Energi dalam mengembangkan ide menjadi
            karya yang bermanfaat.
          </p>
        </div>

        <div class="col-lg-4">
          <div class="input-group">
            <span
              class="input-group-text bg-white border-end-0 text-secondary"
            >
              <i class="bi bi-search"></i>
            </span>
            <input
              type="search"
              id="searchBerita"
              class="form-control border-start-0 shadow-none"
              placeholder="Cari berita atau topik..."
              aria-label="Cari berita"
            />
          </div>
        </div>
      </div>

      <!-- Berita Utama (Terbaru) -->
      @if ($beritaUtama)
        <div class="mb-4 berita-item">
          <div
            class="card rounded-1 border border-light-subtle shadow-none overflow-hidden"
          >
            <div class="row g-0 align-items-stretch">
              <div class="col-12 col-lg-6">
                @if (!empty($beritaUtama['gambar']))
                  <img
                    src="{{ asset('img/' . $beritaUtama['gambar']) }}"
                    alt="{{ $beritaUtama['judul'] }}"
                    class="w-100 h-100 object-fit-cover"
                    style="min-height: 280px"
                  />
                @else
                  <div
                    class="bg-body-secondary bg-opacity-50 h-100 d-flex flex-column align-items-center justify-content-center text-secondary p-5"
                    style="min-height: 280px"
                  >
                    <i class="bi bi-image fs-2 mb-1"></i>
                    <span>Gambar placeholder</span>
                  </div>
                @endif
              </div>

              <div class="col-12 col-lg-6">
                <div
                  class="card-body p-4 p-lg-5 h-100 d-flex flex-column justify-content-center"
                >
                  <div class="d-flex align-items-center gap-3 mb-3">
                    <span
                      class="{{ $beritaUtama['badge_class'] }} fw-bold text-uppercase rounded-1 px-2 py-1"
                      style="font-size: 11px; letter-spacing: 0.06em"
                    >
                      {{ $beritaUtama['badge'] }}
                    </span>
                    <span class="text-secondary">{{ $beritaUtama['tanggal'] }}</span>
                  </div>

                  <h2
                    class="fw-bold fs-3 text-dark mb-3"
                    style="line-height: 1.3"
                  >
                    {{ $beritaUtama['judul'] }}
                  </h2>

                  <p class="text-secondary mb-4" style="line-height: 1.65">
                    {{ $beritaUtama['ringkasan'] }}
                  </p>

                  <div>
                    <a
                      href="{{ route('berita.detail', $beritaUtama['slug']) }}"
                      class="link-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1"
                    >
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

      <!-- Subjudul Jelajahi Berita -->
      <div class="mb-4">
        <h2 class="fw-bold fs-4 text-dark mb-0">Jelajahi Berita</h2>
      </div>

      <!-- Pesan Jika Pencarian Tidak Ditemukan -->
      <div
        id="emptySearchAlert"
        class="alert alert-light border text-center text-secondary py-4 d-none"
      >
        Tidak ada berita yang sesuai dengan kata kunci pencarian Anda.
      </div>

      <div class="row g-4">
        @foreach ($beritaLainnya as $item)
          <div class="col-12 col-md-6 col-lg-4 berita-item">
            <div
              class="card h-100 rounded-1 border border-light-subtle shadow-none"
            >
              @if (!empty($item['gambar']))
                <img
                  src="{{ asset('img/' . $item['gambar']) }}"
                  alt="{{ $item['judul'] }}"
                  class="w-100 object-fit-cover"
                  style="height: 220px"
                />
              @else
                <div
                  class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                  style="height: 220px"
                >
                  <i class="bi bi-image fs-2 mb-1"></i>
                  <span>Gambar placeholder</span>
                </div>
              @endif

              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <span
                    class="{{ $item['badge_class'] }} fw-bold text-uppercase rounded-1 px-2 py-1"
                    style="font-size: 11px; letter-spacing: 0.06em"
                  >
                    {{ $item['badge'] }}
                  </span>
                  <span class="text-secondary">{{ $item['tanggal'] }}</span>
                </div>

                <h5
                  class="fw-bold fs-5 text-dark mb-2"
                  style="line-height: 1.35"
                >
                  {{ $item['judul'] }}
                </h5>

                <p class="text-secondary mb-4" style="line-height: 1.6">
                  {{ $item['ringkasan'] }}
                </p>

                <div class="mt-auto">
                  <a
                    href="{{ route('berita.detail', $item['slug']) }}"
                    class="link-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1"
                  >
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
    const searchInput = document.getElementById("searchBerita");
    const beritaItems = document.querySelectorAll(".berita-item");
    const emptyAlert = document.getElementById("emptySearchAlert");

    searchInput.addEventListener("input", () => {
      const keyword = searchInput.value.toLowerCase().trim();
      let visibleCount = 0;

      beritaItems.forEach((item) => {
        const text = item.textContent.toLowerCase();
        const match = text.includes(keyword);
        item.classList.toggle("d-none", !match);
        if (match) visibleCount++;
      });

      emptyAlert.classList.toggle("d-none", visibleCount > 0);
    });
  </script>
@endpush
