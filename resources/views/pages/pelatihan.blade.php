@extends('layouts.app')

@section('title', 'Pelatihan - Sinergi Sanggar Konversi Energi')

@php
  $pelatihanList = [
      [
          'id' => 'dasar-konversi-energi',
          'judul' => 'Dasar Konversi Energi',
          'tanggal_badge' => ['hari' => '10', 'bulan_tahun' => 'JAN 2027'],
          'tanggal' => 'Mulai 10 Januari 2027',
          'waktu' => 'Sabtu, 10.00–12.00 WIB',
          'tempat' => 'Lab Energi & Workshop SINERGI',
          'durasi' => '8 pertemuan',
          'peserta' => 'Pelajar SMP & SMA',
          'deskripsi_singkat' => 'Pengenalan sel surya, generator, dan rangkaian sederhana untuk pemula.',
          'deskripsi_lengkap' => 'Program pengenalan komprehensif mengenai prinsip dasar konversi energi, pengukuran tegangan/arus, perancangan rangkaian kelistrikan dasar, serta praktik perakitan modul sel surya dan generator mini untuk pemula.',
      ],
      [
          'id' => 'robotika-mikrokontroler',
          'judul' => 'Robotika & Mikrokontroler',
          'tanggal_badge' => ['hari' => '16', 'bulan_tahun' => 'JAN 2027'],
          'tanggal' => 'Mulai 16 Januari 2027',
          'waktu' => 'Sabtu, 13.00–15.30 WIB',
          'tempat' => 'Ruang Praktik Elektronika & IoT SINERGI',
          'durasi' => '10 pertemuan',
          'peserta' => 'Kelas lanjutan',
          'deskripsi_singkat' => 'Membuat sistem otomatis yang membaca sensor dan mengatur energi secara efisien.',
          'deskripsi_lengkap' => 'Kelas lanjutan yang membahas pemrograman mikrokontroler, pembacaan sensor lingkungan/energi, kendali aktuator, serta perancangan sistem otomasi dan manajemen daya efisien.',
      ],
      [
          'id' => 'energi-surya-angin',
          'judul' => 'Energi Surya & Angin',
          'tanggal_badge' => ['hari' => '23', 'bulan_tahun' => 'JAN 2027'],
          'tanggal' => 'Mulai 23 Januari 2027',
          'waktu' => 'Minggu, 08.00–11.00 WIB',
          'tempat' => 'Area Uji Terbuka & Bengkel SINERGI',
          'durasi' => '6 pertemuan',
          'peserta' => 'Umum',
          'deskripsi_singkat' => 'Merancang pembangkit mini surya dan kincir angin, lalu mengujinya di area terbuka.',
          'deskripsi_lengkap' => 'Pelatihan praktik perancangan dan pengujian prototipe pembangkit listrik tenaga surya (PLTS) skala kecil serta turbin angin mini, lengkap dengan analisis performa daya di area terbuka.',
      ],
      [
          'id' => 'desain-prototipe-inovasi',
          'judul' => 'Desain Prototipe Inovasi',
          'tanggal_badge' => ['hari' => '30', 'bulan_tahun' => 'JAN 2027'],
          'tanggal' => 'Mulai 30 Januari 2027',
          'waktu' => 'Sabtu, 09.00–12.00 WIB',
          'tempat' => 'Studio Desain & Inkubasi Karya SINERGI',
          'durasi' => '12 pertemuan',
          'peserta' => 'Pelajar & Umum',
          'deskripsi_singkat' => 'Dari ide ke produk: sketsa, pemilihan bahan, hingga presentasi karya di akhir program.',
          'deskripsi_lengkap' => 'Pendampingan penuh mengubah gagasan menjadi prototipe siap uji dan presentasi—mencakup identifikasi masalah, pembuatan sketsa/desain, pemilihan material, perakitan, hingga pitching karya.',
      ],
  ];
@endphp

@push('styles')
  <style>
    .program-card {
      transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .program-card:hover {
      border-color: #cfe2ff !important;
      background-color: #fbfdff;
    }
  </style>
@endpush

@section('content')
  <!-- Katalog Pelatihan -->
  <section class="py-5">
    <div class="container">
      <!-- Header -->
      <div class="mb-5">
        <span
          class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold"
        >
          Pelatihan
        </span>
        <h1 class="fw-bold hero-title text-dark mb-2">
          Katalog Pelatihan.
        </h1>
        <p class="text-secondary mb-0">
          Klik <strong>Detail Pelatihan</strong> untuk melihat informasi tempat pelaksanaan dan membuka formulir pendaftaran.
        </p>
      </div>

      <!-- Daftar Katalog Pelatihan -->
      <div class="row g-4">
        @foreach ($pelatihanList as $program)
          <div class="col-12 col-md-6">
            <div class="card h-100 rounded-1 border border-light-subtle shadow-none p-4 program-card">
              <div class="d-flex align-items-start gap-3 h-100">
                <div
                  class="bg-primary-subtle text-primary rounded-3 px-3 py-2 text-center flex-shrink-0"
                  style="min-width: 72px"
                >
                  <div class="fw-bold fs-4 lh-1">{{ $program['tanggal_badge']['hari'] }}</div>
                  <div
                    class="fw-semibold text-uppercase mt-1"
                    style="font-size: 10px; letter-spacing: 0.05em"
                  >
                    {{ $program['tanggal_badge']['bulan_tahun'] }}
                  </div>
                </div>

                <div class="flex-grow-1 d-flex flex-column h-100">
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                    <h5 class="fw-bold text-dark mb-0">{{ $program['judul'] }}</h5>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-medium">
                      {{ $program['peserta'] }}
                    </span>
                  </div>

                  <p class="text-secondary small mb-3" style="line-height: 1.6">
                    {{ $program['deskripsi_singkat'] }}
                  </p>

                  <div
                    class="d-flex flex-wrap align-items-center gap-3 text-secondary small mb-4"
                    style="font-size: 12px"
                  >
                    <span>
                      <i class="bi bi-calendar3 text-primary me-1"></i>{{ $program['tanggal'] }}
                    </span>
                    <span>
                      <i class="bi bi-clock text-primary me-1"></i>{{ $program['waktu'] }}
                    </span>
                  </div>

                  <div class="mt-auto">
                    <button
                      type="button"
                      class="btn btn-outline-primary btn-sm fw-medium px-3 py-2 rounded-2 d-inline-flex align-items-center gap-1"
                      data-bs-toggle="modal"
                      data-bs-target="#detailPelatihan-{{ $program['id'] }}"
                    >
                      <span>Detail Pelatihan</span>
                      <i class="bi bi-arrow-right"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Modal Detail Pelatihan (Informasi Tempat + Form Pendaftaran) -->
  @foreach ($pelatihanList as $program)
    <div class="modal fade" id="detailPelatihan-{{ $program['id'] }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header border-bottom border-light-subtle px-4 py-3">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <h5 class="modal-title fw-bold text-dark mb-0">{{ $program['judul'] }}</h5>
              <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-medium">
                {{ $program['peserta'] }}
              </span>
            </div>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Tutup"
            ></button>
          </div>

          <div class="modal-body p-4">
            <!-- Informasi Tempat & Jadwal -->
            <div class="mb-4">
              <p class="text-secondary small mb-3" style="line-height: 1.7">
                {{ $program['deskripsi_lengkap'] }}
              </p>

              <div class="bg-light rounded-3 p-3 p-md-4 border border-light-subtle">
                <h6 class="fw-bold text-dark small text-uppercase mb-3" style="letter-spacing: 0.05em">
                  Informasi Tempat &amp; Pelaksanaan
                </h6>
                <div class="row g-3 small">
                  <div class="col-12 col-sm-6">
                    <div class="text-secondary mb-1">
                      <i class="bi bi-geo-alt-fill text-primary me-1"></i><strong>Tempat</strong>
                    </div>
                    <div class="text-dark fw-medium">{{ $program['tempat'] }}</div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <div class="text-secondary mb-1">
                      <i class="bi bi-calendar3 text-primary me-1"></i><strong>Tanggal</strong>
                    </div>
                    <div class="text-dark fw-medium">{{ $program['tanggal'] }}</div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <div class="text-secondary mb-1">
                      <i class="bi bi-clock text-primary me-1"></i><strong>Waktu</strong>
                    </div>
                    <div class="text-dark fw-medium">{{ $program['waktu'] }}</div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <div class="text-secondary mb-1">
                      <i class="bi bi-collection text-primary me-1"></i><strong>Durasi</strong>
                    </div>
                    <div class="text-dark fw-medium">{{ $program['durasi'] }}</div>
                  </div>
                </div>
              </div>
            </div>

            <hr class="border-light-subtle my-4" />

            <!-- Form Pendaftaran di Dalam Detail Pelatihan -->
            <div>
              <h5 class="fw-bold text-dark mb-1">Form Pendaftaran</h5>
              <p class="text-secondary small mb-3" style="line-height: 1.6">
                Lengkapi data di bawah ini untuk mendaftar program <strong>{{ $program['judul'] }}</strong>.
              </p>

              <div
                class="alert alert-success d-none small rounded-3 pendaftaran-alert"
                role="alert"
              >
                Pendaftaran untuk <strong>{{ $program['judul'] }}</strong> terkirim! Tim SINERGI akan segera menghubungi Anda.
              </div>

              <form class="pendaftaran-modal-form">
                <input type="hidden" name="program" value="{{ $program['judul'] }}" />

                <div class="row g-3">
                  <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold small text-dark">
                      Nama
                    </label>
                    <input
                      type="text"
                      class="form-control py-2 rounded-3"
                      placeholder="Contoh: Utami Trisna Kinanti"
                      required
                    />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold small text-dark">
                      Instansi
                    </label>
                    <input
                      type="text"
                      class="form-control py-2 rounded-3"
                      placeholder="Contoh: SMKN 54 Jakarta"
                      required
                    />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold small text-dark">
                      No. Telp
                    </label>
                    <input
                      type="tel"
                      class="form-control py-2 rounded-3"
                      placeholder="Contoh: 081234567890"
                      required
                    />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold small text-dark">
                      Foto KTP <span class="text-secondary fw-normal">(opsional)</span>
                    </label>
                    <input
                      type="file"
                      class="form-control py-2 rounded-3"
                      accept="image/*"
                    />
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-semibold small text-dark">
                      Alamat
                    </label>
                    <textarea
                      class="form-control py-2 rounded-3"
                      rows="2"
                      placeholder="Contoh: Jl. Contoh No. 12, Jakarta"
                      required
                    ></textarea>
                  </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                  <button
                    type="button"
                    class="btn btn-secondary btn-sm px-3 py-2 rounded-2"
                    data-bs-dismiss="modal"
                  >
                    Tutup
                  </button>
                  <button
                    type="submit"
                    class="btn btn-warning btn-sm fw-semibold px-4 py-2 rounded-2"
                  >
                    Kirim Pendaftaran
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
@endsection

@push('scripts')
  <script>
    document.querySelectorAll(".pendaftaran-modal-form").forEach((form) => {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        const modalBody = form.closest(".modal-body");
        const alertBox = modalBody ? modalBody.querySelector(".pendaftaran-alert") : null;
        if (alertBox) {
          alertBox.classList.remove("d-none");
        }
        form.reset();
      });
    });
  </script>
@endpush
