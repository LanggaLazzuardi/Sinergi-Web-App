@extends('layouts.app')

@section('title', 'Pelatihan - Sinergi Sanggar Konversi Energi')

@push('styles')
  <style>
    .program-row {
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .program-row:hover {
      background-color: #f8fbff;
    }
  </style>
@endpush

@section('content')
  <!-- Pendaftaran Pelatihan -->
  <section class="py-5">
    <div class="container">
      <!-- Header Kiri Atas -->
      <div class="mb-5">
        <span
          class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 mb-3 fw-semibold"
        >
          Pelatihan
        </span>
        <h1 class="fw-bold hero-title text-dark mb-2">
          Pendaftaran pelatihan.
        </h1>
        <p class="text-secondary mb-0">
          Pilih program yang sesuai dengan minat Anda, lalu isi formulir
          pendaftaran di sebelah kanan.
        </p>
      </div>

      <div class="row gy-5 gx-lg-5 align-items-start">
        <!-- Daftar Program Pelatihan -->
        <div class="col-lg-7">
          <div
            class="d-flex align-items-start gap-3 pb-4 mb-4 border-bottom border-light-subtle program-row rounded-3 p-2"
            data-program="Dasar Konversi Energi"
          >
            <div
              class="bg-primary-subtle text-primary rounded-3 px-3 py-2 text-center flex-shrink-0"
              style="min-width: 72px"
            >
              <div class="fw-bold fs-4 lh-1">10</div>
              <div
                class="fw-semibold text-uppercase mt-1"
                style="font-size: 10px; letter-spacing: 0.05em"
              >
                JAN 2027
              </div>
            </div>

            <div class="flex-grow-1">
              <h5 class="fw-bold text-dark mb-1">Dasar Konversi Energi</h5>
              <p class="text-secondary small mb-2" style="line-height: 1.6">
                Pengenalan sel surya, generator, dan rangkaian sederhana untuk
                pemula.
              </p>
              <div
                class="d-flex flex-wrap align-items-center gap-3 text-success fw-medium"
                style="font-size: 12px"
              >
                <span>&bull; Sabtu, 10.00&ndash;12.00 WIB</span>
                <span>&bull; 8 pertemuan</span>
              </div>
              <div
                class="text-success fw-medium mt-1"
                style="font-size: 12px"
              >
                &bull; Pelajar SMP &amp; SMA
              </div>
            </div>
          </div>

          <div
            class="d-flex align-items-start gap-3 pb-4 mb-4 border-bottom border-light-subtle program-row rounded-3 p-2"
            data-program="Robotika & Mikrokontroler"
          >
            <div
              class="bg-primary-subtle text-primary rounded-3 px-3 py-2 text-center flex-shrink-0"
              style="min-width: 72px"
            >
              <div class="fw-bold fs-4 lh-1">16</div>
              <div
                class="fw-semibold text-uppercase mt-1"
                style="font-size: 10px; letter-spacing: 0.05em"
              >
                JAN 2027
              </div>
            </div>

            <div class="flex-grow-1">
              <h5 class="fw-bold text-dark mb-1">
                Robotika &amp; Mikrokontroler
              </h5>
              <p class="text-secondary small mb-2" style="line-height: 1.6">
                Membuat sistem otomatis yang membaca sensor dan mengatur
                energi secara efisien.
              </p>
              <div
                class="d-flex flex-wrap align-items-center gap-3 text-success fw-medium"
                style="font-size: 12px"
              >
                <span>&bull; Sabtu, 13.00&ndash;15.30 WIB</span>
                <span>&bull; 10 pertemuan</span>
                <span>&bull; Kelas lanjutan</span>
              </div>
            </div>
          </div>

          <div
            class="d-flex align-items-start gap-3 pb-4 mb-4 border-bottom border-light-subtle program-row rounded-3 p-2"
            data-program="Energi Surya & Angin"
          >
            <div
              class="bg-primary-subtle text-primary rounded-3 px-3 py-2 text-center flex-shrink-0"
              style="min-width: 72px"
            >
              <div class="fw-bold fs-4 lh-1">23</div>
              <div
                class="fw-semibold text-uppercase mt-1"
                style="font-size: 10px; letter-spacing: 0.05em"
              >
                JAN 2027
              </div>
            </div>

            <div class="flex-grow-1">
              <h5 class="fw-bold text-dark mb-1">Energi Surya &amp; Angin</h5>
              <p class="text-secondary small mb-2" style="line-height: 1.6">
                Merancang pembangkit mini surya dan kincir angin, lalu
                mengujinya di area terbuka.
              </p>
              <div
                class="d-flex flex-wrap align-items-center gap-3 text-success fw-medium"
                style="font-size: 12px"
              >
                <span>&bull; Minggu, 08.00&ndash;11.00 WIB</span>
                <span>&bull; 6 pertemuan</span>
                <span>&bull; Umum</span>
              </div>
            </div>
          </div>

          <div
            class="d-flex align-items-start gap-3 pb-2 program-row rounded-3 p-2"
            data-program="Desain Prototipe Inovasi"
          >
            <div
              class="bg-primary-subtle text-primary rounded-3 px-3 py-2 text-center flex-shrink-0"
              style="min-width: 72px"
            >
              <div class="fw-bold fs-4 lh-1">30</div>
              <div
                class="fw-semibold text-uppercase mt-1"
                style="font-size: 10px; letter-spacing: 0.05em"
              >
                JAN 2027
              </div>
            </div>

            <div class="flex-grow-1">
              <h5 class="fw-bold text-dark mb-1">Desain Prototipe Inovasi</h5>
              <p class="text-secondary small mb-2" style="line-height: 1.6">
                Dari ide ke produk: sketsa, pemilihan bahan, hingga presentasi
                karya di akhir program.
              </p>
              <div
                class="d-flex flex-wrap align-items-center gap-3 text-success fw-medium"
                style="font-size: 12px"
              >
                <span>&bull; Sabtu, 09.00&ndash;12.00 WIB</span>
                <span>&bull; 12 pertemuan</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Kartu Formulir Pendaftaran -->
        <div class="col-lg-5">
          <div class="card border-0 shadow rounded-4 p-4 p-md-5 bg-white">
            <h4 class="fw-bold text-dark mb-1">Formulir Pendaftaran</h4>
            <p class="text-secondary small mb-4" style="line-height: 1.6">
              Isi data dengan lengkap. Tim sanggar akan menghubungi Anda
              melalui Whatsapp.
            </p>

            <div
              id="formAlert"
              class="alert alert-success d-none small rounded-3"
              role="alert"
            >
              Pendaftaran terkirim! Tim SINERGI akan segera menghubungi Anda
              melalui WhatsApp.
            </div>

            <form id="pendaftaranForm">
              <div class="mb-3">
                <label
                  for="namaLengkap"
                  class="form-label fw-semibold small text-dark"
                >
                  Nama Lengkap
                </label>
                <input
                  type="text"
                  class="form-control py-2 rounded-3"
                  id="namaLengkap"
                  placeholder="Contoh: Utami Trisna Kinanti"
                  required
                />
              </div>

              <div class="mb-3">
                <label
                  for="asalInstansi"
                  class="form-label fw-semibold small text-dark"
                >
                  Asal Sekolah / Instansi
                </label>
                <input
                  type="text"
                  class="form-control py-2 rounded-3"
                  id="asalInstansi"
                  placeholder="Contoh: SMKN 54 Jakarta"
                  required
                />
              </div>

              <div class="mb-3">
                <label
                  for="noWhatsapp"
                  class="form-label fw-semibold small text-dark"
                >
                  No. Whatsapp
                </label>
                <input
                  type="tel"
                  class="form-control py-2 rounded-3"
                  id="noWhatsapp"
                  placeholder="Contoh: 081234567890"
                  required
                />
              </div>

              <div class="mb-4">
                <label
                  for="pilihanPelatihan"
                  class="form-label fw-semibold small text-dark"
                >
                  Pilihan Pelatihan
                </label>
                <select
                  class="form-select py-2 rounded-3"
                  id="pilihanPelatihan"
                  required
                >
                  <option value="" selected disabled>
                    Pilih program pelatihan
                  </option>
                  <option value="Dasar Konversi Energi">
                    Dasar Konversi Energi
                  </option>
                  <option value="Robotika & Mikrokontroler">
                    Robotika &amp; Mikrokontroler
                  </option>
                  <option value="Energi Surya & Angin">
                    Energi Surya &amp; Angin
                  </option>
                  <option value="Desain Prototipe Inovasi">
                    Desain Prototipe Inovasi
                  </option>
                </select>
              </div>

              <div class="d-grid">
                <button
                  type="submit"
                  class="btn btn-warning fw-semibold py-2 rounded-3"
                >
                  Kirim Pendaftaran
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    const programRows = document.querySelectorAll(".program-row");
    const pilihanSelect = document.getElementById("pilihanPelatihan");
    const pendaftaranForm = document.getElementById("pendaftaranForm");
    const formAlert = document.getElementById("formAlert");

    programRows.forEach((row) => {
      row.addEventListener("click", () => {
        const programName = row.dataset.program;
        if (pilihanSelect && programName) {
          pilihanSelect.value = programName;
          pilihanSelect.focus();
        }
      });
    });

    pendaftaranForm.addEventListener("submit", (e) => {
      e.preventDefault();
      formAlert.classList.remove("d-none");
      pendaftaranForm.reset();
    });
  </script>
@endpush
