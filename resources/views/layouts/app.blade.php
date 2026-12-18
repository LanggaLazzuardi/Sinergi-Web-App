<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Sanggar Konversi Energi')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />

    <style>
      html {
        scroll-behavior: smooth;
      }

      body {
        font-family: "Inter", sans-serif;
      }

      .hero-img {
        width: 100%;
        max-height: 440px;
        object-fit: cover;
      }

      .hero-title {
        font-size: clamp(1.75rem, 3.2vw, 2.75rem);
        line-height: 1.25;
      }

      /* Style untuk menu navbar aktif */
      .navbar .nav-link.active {
        font-weight: 600 !important;
        color: #0d6efd !important;
        background-color: #e7f1ff !important;
      }
    </style>

    @stack('styles')
  </head>

  <body>
    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Konten Utama -->
    <main>
      @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Bayangan tipis di bawah navbar saat di-scroll (berlaku di semua halaman)
      const mainNavbar = document.getElementById("mainNavbar");
      window.addEventListener("scroll", () => {
        if (window.scrollY > 10) {
          mainNavbar.classList.add("shadow-sm");
        } else {
          mainNavbar.classList.remove("shadow-sm");
        }
      });
    </script>

    @stack('scripts')
  </body>
</html>
