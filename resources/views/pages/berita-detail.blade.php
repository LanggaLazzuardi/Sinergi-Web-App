@extends('layouts.app')

@section('title', $berita['judul'] . ' - Sinergi Sanggar Konversi Energi')

@section('content')
  <!-- Halaman Detail Artikel Berita -->
  <article class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
          <!-- Tombol Kembali -->
          <div class="mb-4">
            <a
              href="{{ route('berita') }}"
              class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-1"
            >
              <i class="bi bi-arrow-left"></i>
              <span>Kembali ke Berita</span>
            </a>
          </div>

          <!-- Meta Kategori, Tanggal & Penulis -->
          <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <span
              class="{{ $berita['badge_class'] }} fw-bold text-uppercase rounded-1 px-2 py-1"
              style="font-size: 11px; letter-spacing: 0.06em"
            >
              {{ $berita['badge'] }}
            </span>
            <span class="text-secondary small">{{ $berita['tanggal'] }}</span>
            @if (!empty($berita['penulis']))
              <span class="text-secondary small">&bull; {{ $berita['penulis'] }}</span>
            @endif
          </div>

          <!-- Judul Artikel -->
          <h1
            class="fw-bold text-dark mb-4"
            style="font-size: clamp(1.75rem, 3.2vw, 2.5rem); line-height: 1.25"
          >
            {{ $berita['judul'] }}
          </h1>

          <!-- Gambar Utama Artikel -->
          <div class="rounded-1 overflow-hidden border border-light-subtle mb-4">
            @if (!empty($berita['gambar']))
              <img
                src="{{ asset('img/' . $berita['gambar']) }}"
                alt="{{ $berita['judul'] }}"
                class="w-100 object-fit-cover"
                style="max-height: 440px"
              />
            @else
              <div
                class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
                style="height: 320px"
              >
                <i class="bi bi-image fs-2 mb-1"></i>
                <span class="small">Gambar placeholder</span>
              </div>
            @endif
          </div>

          <!-- Isi Artikel -->
          <div class="mb-5">
            @foreach ($berita['paragraf'] as $paragraf)
              <p class="text-secondary mb-3" style="line-height: 1.8">
                {{ $paragraf }}
              </p>
            @endforeach
          </div>

          <hr class="border-light-subtle my-5" />

          <!-- Berita Lainnya -->
          @if (!empty($beritaTerkait) && count($beritaTerkait) > 0)
            <div>
              <h2 class="fw-bold fs-4 text-dark mb-4">Berita Lainnya</h2>
              <div class="row g-4">
                @foreach ($beritaTerkait as $terkait)
                  <div class="col-12 col-md-4">
                    <div
                      class="card h-100 rounded-1 border border-light-subtle shadow-none"
                    >
                      <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 mb-2">
                          <span
                            class="{{ $terkait['badge_class'] }} fw-bold text-uppercase rounded-1 px-2 py-1"
                            style="font-size: 10px; letter-spacing: 0.06em"
                          >
                            {{ $terkait['badge'] }}
                          </span>
                          <span class="text-secondary small">{{ $terkait['tanggal'] }}</span>
                        </div>

                        <h6
                          class="fw-bold text-dark mb-2"
                          style="line-height: 1.4"
                        >
                          {{ $terkait['judul'] }}
                        </h6>

                        <div class="mt-auto pt-2">
                          <a
                            href="{{ route('berita.detail', $terkait['slug']) }}"
                            class="link-primary text-decoration-none small fw-medium d-inline-flex align-items-center gap-1"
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
          @endif
        </div>
      </div>
    </div>
  </article>
@endsection
