@extends('layouts.app')

@section('title', 'Prestasi & Alumni - Sinergi Sanggar Konversi Energi')

@php
  $prestasiList = collect([
      [
          'tahun' => '2025',
          'tingkat' => 'TINGKAT NASIONAL',
          'badge_class' => 'bg-success-subtle text-success',
          'judul' => 'Penghargaan Karya Inovasi Pelajar',
          'deskripsi' => 'Desain lampu malam otomatis bertenaga surya.',
      ],
      [
          'tahun' => '2025',
          'tingkat' => 'TINGKAT KOTA',
          'badge_class' => 'bg-success-subtle text-success',
          'judul' => 'Juara Harapan Lomba Desain Produk',
          'deskripsi' => 'Konsep alat pengolah sampah organik menjadi biogas.',
      ],
      [
          'tahun' => '2026',
          'tingkat' => 'TINGKAT NASIONAL',
          'badge_class' => 'bg-success-subtle text-success',
          'judul' => 'Juara 1 Lomba Inovasi Energi Terbarukan',
          'deskripsi' => 'Kategori pembangkit surya skala rumah tangga.',
      ],
      [
          'tahun' => '2026',
          'tingkat' => 'TINGKAT PROVINSI',
          'badge_class' => 'bg-success-subtle text-success',
          'judul' => 'Finalis Pameran Sains Pelajar',
          'deskripsi' => 'Prototipe kincir angin mini dengan sistem penyimpanan daya.',
      ],
  ])->sortBy('tahun')->values();

  $alumniList = [
      [
          'inisial' => 'RP',
          'nama' => 'Rizky Pratama',
          'angkatan' => 'Alumni 2019',
          'profil' => 'Kini bekerja sebagai teknisi instalasi PLTS di sebuah perusahaan energi swasta.',
          'kiprah' => 'Memasang sistem surya untuk puluhan rumah warga dan sekolah di pedesaan.',
      ],
      [
          'inisial' => 'AN',
          'nama' => 'Anindya Putri',
          'angkatan' => 'Alumni 2020',
          'profil' => 'Mahasiswi teknik elektro yang fokus pada sistem penyimpanan energi.',
          'kiprah' => 'Juara pada kompetisi karya tulis ilmiah bidang energi terbarukan.',
      ],
      [
          'inisial' => 'BS',
          'nama' => 'Bagas Saputra',
          'angkatan' => 'Alumni 2021',
          'profil' => 'Pendiri usaha kecil pengolahan limbah organik menjadi energi dan pupuk.',
          'kiprah' => 'Menjadi mentor muda untuk peserta baru di sanggar.',
      ],
  ];
@endphp

@section('content')
  <!-- Prestasi -->
  <section class="py-5">
    <div class="container">
      <div class="mb-4 pb-2">
        <span
          class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold"
        >
          Prestasi
        </span>
        <h1 class="fw-bold hero-title text-dark mb-2">
          Capaian yang kami banggakan.
        </h1>
        <p class="text-secondary mb-0">
          Penghargaan dan prestasi peserta sanggar dalam lomba dan pameran
          inovasi energi.
        </p>
      </div>

      <div class="row g-4">
        @foreach ($prestasiList as $item)
          <div class="col-12 col-md-6 col-lg-4">
            <div
              class="card h-100 rounded-1 border border-light-subtle shadow-none p-4"
            >
              <div
                class="d-flex align-items-center justify-content-between mb-3"
              >
                <span class="text-secondary small fw-medium">
                  {{ $item['tahun'] }}
                </span>
                <div
                  class="rounded-circle bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center flex-shrink-0"
                  style="width: 40px; height: 40px"
                >
                  <i class="bi bi-award"></i>
                </div>
              </div>

              <div
                class="{{ $item['badge_class'] }} fw-bold text-uppercase rounded-1 px-3 py-1 mb-3"
                style="font-size: 11px; letter-spacing: 0.06em"
              >
                {{ $item['tingkat'] }}
              </div>

              <h5 class="fw-bold text-dark mb-2">
                {{ $item['judul'] }}
              </h5>
              <p class="text-secondary small mb-0" style="line-height: 1.6">
                {{ $item['deskripsi'] }}
              </p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Jejak Alumni -->
  <section class="pt-2 pb-5">
    <div class="container">
      <h2 class="fw-bold text-dark mb-4">Jejak Alumni</h2>

      <div class="row g-4">
        @foreach ($alumniList as $alumni)
          <div class="col-12 col-md-6 col-lg-4">
            <div
              class="card h-100 rounded-1 border border-light-subtle shadow-none p-4"
            >
              <div
                class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px; font-size: 14px"
              >
                {{ $alumni['inisial'] }}
              </div>

              <h5 class="fw-bold text-dark mb-1">{{ $alumni['nama'] }}</h5>
              <p class="text-success small fw-semibold mb-3">
                {{ $alumni['angkatan'] }}
              </p>

              <p class="text-secondary small mb-3" style="line-height: 1.6">
                {{ $alumni['profil'] }}
              </p>

              <hr class="border-light-subtle my-3" />

              <div class="fw-bold text-dark small mb-1">Jejak kiprah</div>
              <p class="text-secondary small mb-0" style="line-height: 1.6">
                {{ $alumni['kiprah'] }}
              </p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
