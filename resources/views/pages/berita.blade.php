@extends('layouts.app')

@section('title', 'Berita - Sinergi Sanggar Konversi Energi')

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

      <!-- Berita Utama -->
      <div class="mb-4 berita-item">
        <div
          class="card rounded-1 border border-light-subtle shadow-none overflow-hidden"
        >
          <div class="row g-0 align-items-stretch">
            <div class="col-12 col-lg-6">
              <div
                class="bg-body-secondary bg-opacity-50 h-100 d-flex flex-column align-items-center justify-content-center text-secondary p-5"
                style="min-height: 280px"
              >
                <i class="bi bi-image fs-2 mb-1"></i>
                <span>Gambar placeholder</span>
              </div>
            </div>

            <div class="col-12 col-lg-6">
              <div
                class="card-body p-4 p-lg-5 h-100 d-flex flex-column justify-content-center"
              >
                <div class="d-flex align-items-center gap-3 mb-3">
                  <span
                    class="bg-success-subtle text-success fw-bold text-uppercase rounded-1 px-2 py-1"
                    style="font-size: 11px; letter-spacing: 0.06em"
                  >
                    PRESTASI
                  </span>
                  <span class="text-secondary">12 Desember 2026</span>
                </div>

                <h2
                  class="fw-bold fs-3 text-dark mb-3"
                  style="line-height: 1.3"
                >
                  Dari Gagasan Menjadi Karya: Semangat Inovasi di Sanggar
                  Konversi Energi
                </h2>

                <p class="text-secondary mb-4" style="line-height: 1.65">
                  Mengenal proses belajar dan berkarya di SINERGI, tempat
                  pelajar mengeksplorasi ilmu konversi energi, mengembangkan
                  prototype, serta berkolaborasi menciptakan solusi teknologi
                  tepat guna.
                </p>

                <div>
                  <a
                    href="#"
                    class="link-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#beritaModal1"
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
        <!-- Berita 2 -->
        <div class="col-12 col-md-6 col-lg-4 berita-item">
          <div
            class="card h-100 rounded-1 border border-light-subtle shadow-none"
          >
            <div
              class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
              style="height: 220px"
            >
              <i class="bi bi-image fs-2 mb-1"></i>
              <span>Gambar placeholder</span>
            </div>

            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex align-items-center gap-3 mb-3">
                <span
                  class="bg-primary-subtle text-primary fw-bold text-uppercase rounded-1 px-2 py-1"
                  style="font-size: 11px; letter-spacing: 0.06em"
                >
                  KEGIATAN
                </span>
                <span class="text-secondary">5 Desember 2026</span>
              </div>

              <h5
                class="fw-bold fs-5 text-dark mb-2"
                style="line-height: 1.35"
              >
                Workshop kincir angin mini digelar di tiga sekolah pesisir
              </h5>

              <p class="text-secondary mb-4" style="line-height: 1.6">
                Peserta belajar merakit turbin sederhana dan mengukur daya
                yang dihasilkan di area terbuka.
              </p>

              <div class="mt-auto">
                <a
                  href="#"
                  class="link-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1"
                  data-bs-toggle="modal"
                  data-bs-target="#beritaModal2"
                >
                  <span>Baca selengkapnya</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Berita 3 -->
        <div class="col-12 col-md-6 col-lg-4 berita-item">
          <div
            class="card h-100 rounded-1 border border-light-subtle shadow-none"
          >
            <div
              class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
              style="height: 220px"
            >
              <i class="bi bi-image fs-2 mb-1"></i>
              <span>Gambar placeholder</span>
            </div>

            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex align-items-center gap-3 mb-3">
                <span
                  class="bg-success-subtle text-success fw-bold text-uppercase rounded-1 px-2 py-1"
                  style="font-size: 11px; letter-spacing: 0.06em"
                >
                  INOVASI ENERGI
                </span>
                <span class="text-secondary">28 November 2026</span>
              </div>

              <h5
                class="fw-bold fs-5 text-dark mb-2"
                style="line-height: 1.35"
              >
                SINERGI menjalin kerja sama dengan komunitas energi desa
              </h5>

              <p class="text-secondary mb-4" style="line-height: 1.6">
                Kerja sama ini membuka program pendampingan bagi pelajar untuk
                membangun biogas skala rumah tangga.
              </p>

              <div class="mt-auto">
                <a
                  href="#"
                  class="link-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1"
                  data-bs-toggle="modal"
                  data-bs-target="#beritaModal3"
                >
                  <span>Baca selengkapnya</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Berita 4 -->
        <div class="col-12 col-md-6 col-lg-4 berita-item">
          <div
            class="card h-100 rounded-1 border border-light-subtle shadow-none"
          >
            <div
              class="bg-body-secondary bg-opacity-50 d-flex flex-column align-items-center justify-content-center text-secondary"
              style="height: 220px"
            >
              <i class="bi bi-image fs-2 mb-1"></i>
              <span>Gambar placeholder</span>
            </div>

            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex align-items-center gap-3 mb-3">
                <span
                  class="bg-warning-subtle text-warning-emphasis fw-bold text-uppercase rounded-1 px-2 py-1"
                  style="font-size: 11px; letter-spacing: 0.06em"
                >
                  KOLABORASI TIM
                </span>
                <span class="text-secondary">20 November 2026</span>
              </div>

              <h5
                class="fw-bold fs-5 text-dark mb-2"
                style="line-height: 1.35"
              >
                Pendaftaran gelombang pertama program Januari 2027 dibuka
              </h5>

              <p class="text-secondary mb-4" style="line-height: 1.6">
                Empat program pelatihan dibuka untuk pelajar SMP dan SMA.
                Kuota terbatas untuk setiap kelas.
              </p>

              <div class="mt-auto">
                <a
                  href="#"
                  class="link-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1"
                  data-bs-toggle="modal"
                  data-bs-target="#beritaModal4"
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
  </section>

  <!-- Modal Berita 1 -->
  <div class="modal fade" id="beritaModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success-subtle text-success">PRESTASI</span>
            <span class="text-secondary">12 Desember 2026</span>
          </div>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body pt-2">
          <h4 class="fw-bold mb-3">
            Dari Gagasan Menjadi Karya: Semangat Inovasi di Sanggar Konversi
            Energi
          </h4>
          <p class="text-secondary mb-3" style="line-height: 1.75">
            Mengenal proses belajar dan berkarya di SINERGI, tempat pelajar
            mengeksplorasi ilmu konversi energi, mengembangkan prototype,
            serta berkolaborasi menciptakan solusi teknologi tepat guna.
          </p>
          <p class="text-secondary mb-0" style="line-height: 1.75">
            Selama proses pembinaan, peserta tidak hanya mempelajari teori
            dasar kelistrikan dan energi terbarukan, tetapi juga merakit alat
            secara langsung, mengujinya di lapangan, hingga mempresentasikan
            hasil karya di berbagai ajang kompetisi dan pameran.
          </p>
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

  <!-- Modal Berita 2 -->
  <div class="modal fade" id="beritaModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary">KEGIATAN</span>
            <span class="text-secondary">5 Desember 2026</span>
          </div>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body pt-2">
          <h4 class="fw-bold mb-3">
            Workshop kincir angin mini digelar di tiga sekolah pesisir
          </h4>
          <p class="text-secondary mb-3" style="line-height: 1.75">
            Peserta belajar merakit turbin sederhana dan mengukur daya yang
            dihasilkan di area terbuka.
          </p>
          <p class="text-secondary mb-0" style="line-height: 1.75">
            Kegiatan praktik langsung ini mengajak siswa memahami hubungan
            bentuk bilah, kecepatan angin, dan keluaran tegangan listrik
            secara terukur.
          </p>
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

  <!-- Modal Berita 3 -->
  <div class="modal fade" id="beritaModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success-subtle text-success"
              >INOVASI ENERGI</span
            >
            <span class="text-secondary">28 November 2026</span>
          </div>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body pt-2">
          <h4 class="fw-bold mb-3">
            SINERGI menjalin kerja sama dengan komunitas energi desa
          </h4>
          <p class="text-secondary mb-3" style="line-height: 1.75">
            Kerja sama ini membuka program pendampingan bagi pelajar untuk
            membangun biogas skala rumah tangga.
          </p>
          <p class="text-secondary mb-0" style="line-height: 1.75">
            Melalui kolaborasi ini, peserta dapat melihat langsung penerapan
            teknologi bioenergi di masyarakat sekaligus merancang solusi yang
            relevan dengan kebutuhan warga.
          </p>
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

  <!-- Modal Berita 4 -->
  <div class="modal fade" id="beritaModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-3 border-0 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning-subtle text-warning-emphasis"
              >KOLABORASI TIM</span
            >
            <span class="text-secondary">20 November 2026</span>
          </div>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Tutup"
          ></button>
        </div>
        <div class="modal-body pt-2">
          <h4 class="fw-bold mb-3">
            Pendaftaran gelombang pertama program Januari 2027 dibuka
          </h4>
          <p class="text-secondary mb-3" style="line-height: 1.75">
            Empat program pelatihan dibuka untuk pelajar SMP dan SMA. Kuota
            terbatas untuk setiap kelas agar pendampingan praktik berjalan
            maksimal.
          </p>
          <p class="text-secondary mb-0" style="line-height: 1.75">
            Calon peserta dapat memilih kelas Dasar Konversi Energi, Robotika
            &amp; Mikrokontroler, Energi Surya &amp; Angin, maupun Desain
            Prototipe Inovasi melalui halaman pendaftaran pelatihan.
          </p>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <a href="{{ route('pelatihan') }}" class="btn btn-primary btn-sm">
            Ke Halaman Pelatihan
          </a>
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
