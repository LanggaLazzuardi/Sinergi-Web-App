<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Sinergi Sanggar Konversi Energi')</title>

    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Inter", sans-serif;
            text-align: justify;
            text-justify: inter-word;
        }

        .navbar .nav-link.active {
            font-weight: 600 !important;
            color: #0d6efd !important;
            background-color: #e7f1ff !important;
        }

        .navbar,
        .navbar *,
        .btn,
        .badge,
        .alert,
        .modal-header,
        .modal-footer,
        .input-group,
        .form-label,
        .form-control,
        .form-select,
        .card-header,
        .pagination,
        .breadcrumb,
        .nav,
        .dropdown-menu,
        table,
        th,
        td,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .text-center,
        .text-start,
        .text-end {
            text-align: inherit;
        }

        .text-center {
            text-align: center !important;
        }

        .text-start {
            text-align: left !important;
        }

        .text-end {
            text-align: right !important;
        }

        .navbar,
        .btn,
        .badge,
        .modal-header,
        .modal-footer,
        .input-group-text,
        .form-label,
        th {
            text-align: left;
        }
    </style>

    @stack('styles')
</head>

<body>
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const mainNavbar = document.getElementById("mainNavbar");
        if (mainNavbar) {
            window.addEventListener(
                "scroll",
                () => {
                    mainNavbar.classList.toggle("shadow-sm", window.scrollY > 10);
                },
                { passive: true }
            );
        }
    </script>

    @stack('scripts')
</body>

</html>
