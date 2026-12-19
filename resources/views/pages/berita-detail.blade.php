@extends('layouts.app')

@section('title', $berita['judul'] . ' - Sinergi Sanggar Konversi Energi')

@section('content')
    {{-- Halaman Detail Artikel Berita --}}
    <article class="py-4 py-md-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 min-w-0">
                    {{-- Tombol Kembali --}}
                    <div class="mb-3">
                        <a href="{{ route('berita') }}"
                            class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali ke Berita</span>
                        </a>
                    </div>

                    {{-- Meta Kategori, Tanggal & Penulis --}}
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge {{ $berita['badge_class'] }} fw-semibold text-uppercase rounded-1 px-2 py-1">
                            {{ $berita['badge'] }}
                        </span>
                        <span class="text-secondary small">{{ $berita['tanggal'] }}</span>
                        @if (!empty($berita['penulis']))
                            <span class="text-secondary small text-break">&bull; {{ $berita['penulis'] }}</span>
                        @endif
                    </div>

                    {{-- Judul Artikel --}}
                    <h1 class="fw-bold fs-4 fs-md-3 text-dark mb-3" style="line-height: 1.3;">
                        {{ $berita['judul'] }}
                    </h1>

                    {{-- Gambar Utama Artikel --}}
                    <div
                        class="ratio ratio-16x9 rounded-2 overflow-hidden border border-light-subtle mb-4 bg-body-secondary bg-opacity-50">
                        @if (!empty($berita['gambar']))
                            <img src="{{ asset('img/' . $berita['gambar']) }}" alt="{{ $berita['judul'] }}"
                                class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center text-secondary p-3">
                                <i class="bi bi-image fs-4 mb-1"></i>
                                <span class="small">Gambar placeholder</span>
                            </div>
                        @endif
                    </div>

                    {{-- Isi Artikel --}}
                    <div class="mb-4">
                        @foreach ($berita['paragraf'] as $paragraf)
                            <p class="text-secondary small fs-sm-normal mb-3"
                                style="line-height: 1.75; text-align: justify;">
                                {{ $paragraf }}
                            </p>
                        @endforeach
                    </div>

                    <hr class="border-light-subtle my-4">

                    {{-- Berita Lainnya --}}
                    @if (!empty($beritaTerkait) && count($beritaTerkait) > 0)
                        <div>
                            <h2 class="fw-bold fs-5 text-dark mb-3">Berita Lainnya</h2>
                            <div class="row g-3 g-md-4">
                                @foreach ($beritaTerkait as $terkait)
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="card h-100 rounded-2 border border-light-subtle shadow-none">
                                            <div class="card-body p-3 d-flex flex-column min-w-0">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                    <span
                                                        class="badge {{ $terkait['badge_class'] }} fw-semibold text-uppercase rounded-1 px-2 py-1">
                                                        {{ $terkait['badge'] }}
                                                    </span>
                                                    <span class="text-secondary small">{{ $terkait['tanggal'] }}</span>
                                                </div>

                                                <h3 class="fw-bold fs-6 text-dark mb-2" style="line-height: 1.4;">
                                                    {{ $terkait['judul'] }}
                                                </h3>

                                                <div class="mt-auto pt-2">
                                                    <a href="{{ route('berita.detail', $terkait['slug']) }}"
                                                        class="link-primary text-decoration-none small fw-medium d-inline-flex align-items-center gap-1">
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
