<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Reservasi Lab</title>
    <!-- Template SB Admin 2 & FontAwesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    @if(file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/custom.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Partial View Navbar -->
    @include('guest.navbar')

    <!-- Content -->
    <div class="container my-5 flex-grow-1">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-white py-3 text-center border-top mt-auto">
        <small class="text-muted">Copyright &copy; Reservasi Lab {{ date('Y') }}</small>
    </footer>

</body>
</html>
