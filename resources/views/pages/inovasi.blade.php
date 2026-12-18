@extends('layouts.app')

@section('title', 'Inovasi - Sinergi Sanggar Konversi Energi')

@section('content')
  <!-- Section Inovasi -->
  <section class="py-5">
    <div class="container">
      <div class="mb-4 pb-2">
        <span
          class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold"
        >
          Inovasi
        </span>
        <h1 class="fw-bold hero-title text-dark mb-2">
          Produk inovasi karya anak–anak.
        </h1>
        <p class="text-secondary mb-0">
          Tiga contoh karya peserta sanggar yang sudah diuji dan dikembangkan
          lebih lanjut.
        </p>
      </div>

      <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div
            class="card h-100 rounded-1 border border-light-subtle shadow-none"
          >
            <div
              class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
              style="height: 220px"
            >
              <i class="bi bi-image fs-2 mb-1"></i>
              <span class="small">Gambar placeholder</span>
            </div>

            <div class="card-body p-4 d-flex flex-column">
              <div
                class="bg-success-subtle text-success fw-bold text-uppercase rounded-1 px-3 py-1 mb-3"
                style="font-size: 11px; letter-spacing: 0.06em"
              >
                ENERGI SURYA
              </div>

              <h5 class="fw-bold text-dark mb-2">Lampu Malam Tenaga Surya</h5>

              <p class="text-secondary small mb-4" style="line-height: 1.6">
                Lampu taman otomatis yang menyimpan energi matahari di siang
                hari dan menyala saat gelap.
              </p>

              <div class="mt-auto">
                <button
                  type="button"
                  class="btn btn-outline-primary btn-sm fw-medium px-3 py-2 rounded-2"
                  data-bs-toggle="modal"
                  data-bs-target="#detailModal1"
                >
                  Lihat Detail
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div
            class="card h-100 rounded-1 border border-light-subtle shadow-none"
          >
            <div
              class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
              style="height: 220px"
            >
              <i class="bi bi-image fs-2 mb-1"></i>
              <span class="small">Gambar placeholder</span>
            </div>

            <div class="card-body p-4 d-flex flex-column">
              <div
                class="bg-success-subtle text-success fw-bold text-uppercase rounded-1 px-3 py-1 mb-3"
                style="font-size: 11px; letter-spacing: 0.06em"
              >
                ENERGI ANGIN
              </div>

              <h5 class="fw-bold text-dark mb-2">
                Kincir Angin Mini Penyimpan Daya
              </h5>

              <p class="text-secondary small mb-4" style="line-height: 1.6">
                Kincir ringan untuk area terbuka yang mengubah angin menjadi
                listrik dan menyimpannya dalam baterai.
              </p>

              <div class="mt-auto">
                <button
                  type="button"
                  class="btn btn-outline-primary btn-sm fw-medium px-3 py-2 rounded-2"
                  data-bs-toggle="modal"
                  data-bs-target="#detailModal2"
                >
                  Lihat Detail
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div
            class="card h-100 rounded-1 border border-light-subtle shadow-none"
          >
            <div
              class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
              style="height: 220px"
            >
              <i class="bi bi-image fs-2 mb-1"></i>
              <span class="small">Gambar placeholder</span>
            </div>

            <div class="card-body p-4 d-flex flex-column">
              <div
                class="bg-success-subtle text-success fw-bold text-uppercase rounded-1 px-3 py-1 mb-3"
                style="font-size: 11px; letter-spacing: 0.06em"
              >
                BIOENERGI
              </div>

              <h5 class="fw-bold text-dark mb-2">
                Pengolah Sampah Organik Jadi Biogas
              </h5>

              <p class="text-secondary small mb-4" style="line-height: 1.6">
                Tabung kecil untuk rumah tangga yang mengubah sisa dapur
                menjadi gas memasak sederhana.
              </p>

              <div class="mt-auto">
                <button
                  type="button"
                  class="btn btn-outline-primary btn-sm fw-medium px-3 py-2 rounded-2"
                  data-bs-toggle="modal"
                  data-bs-target="#detailModal3"
                >
                  Lihat Detail
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal Detail Karya 1 -->
  <div class="modal fade" id="detailModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <span class="badge bg-success-subtle text-success">ENERGI SURYA</span>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body">
          <h5 class="fw-bold mb-2">Lampu Malam Tenaga Surya</h5>
          <p class="text-secondary small mb-3" style="line-height: 1.7">
            Lampu taman otomatis yang memanfaatkan panel surya mini untuk
            mengisi daya baterai pada siang hari dan menyala otomatis
            menggunakan sensor cahaya (LDR) saat malam tiba.
          </p>
          <ul class="list-unstyled small text-secondary mb-0">
            <li class="mb-1">
              <strong>Komponen Utama:</strong> Panel Surya 5V, Baterai Li-Ion,
              Sensor LDR, LED Hemat Daya
            </li>
            <li><strong>Status:</strong> Teruji &amp; Siap Pameran</li>
          </ul>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button
            type="button"
            class="btn btn-secondary btn-sm"
            data-bs-dismiss="modal"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Detail Karya 2 -->
  <div class="modal fade" id="detailModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <span class="badge bg-success-subtle text-success">ENERGI ANGIN</span>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body">
          <h5 class="fw-bold mb-2">Kincir Angin Mini Penyimpan Daya</h5>
          <p class="text-secondary small mb-3" style="line-height: 1.7">
            Turbin angin skala edukasi berbahan ringan yang mengubah energi
            kinetik angin menjadi energi listrik DC dan menyimpannya ke modul
            baterai untuk penerangan darurat.
          </p>
          <ul class="list-unstyled small text-secondary mb-0">
            <li class="mb-1">
              <strong>Komponen Utama:</strong> Generator DC, Baling-baling
              Aerodinamis, Modul Charger
            </li>
            <li><strong>Status:</strong> Teruji Lapangan</li>
          </ul>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button
            type="button"
            class="btn btn-secondary btn-sm"
            data-bs-dismiss="modal"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Detail Karya 3 -->
  <div class="modal fade" id="detailModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <span class="badge bg-success-subtle text-success">BIOENERGI</span>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body">
          <h5 class="fw-bold mb-2">Pengolah Sampah Organik Jadi Biogas</h5>
          <p class="text-secondary small mb-3" style="line-height: 1.7">
            Digester anaerobik portabel skala rumah tangga yang mengolah
            limbah dapur dan sisa organik menjadi gas metana ramah lingkungan
            serta pupuk cair organik.
          </p>
          <ul class="list-unstyled small text-secondary mb-0">
            <li class="mb-1">
              <strong>Komponen Utama:</strong> Tabung Digester Tertutup, Katup
              Pengaman Gas, Penampung Biogas
            </li>
            <li><strong>Status:</strong> Prototipe Proyek Sosial</li>
          </ul>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button
            type="button"
            class="btn btn-secondary btn-sm"
            data-bs-dismiss="modal"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection
