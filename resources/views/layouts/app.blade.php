<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio Saya')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    {{-- Partial Navbar --}}
    @include('partials.navbar')

    {{-- Main Content: satu lebar dan satu padding untuk semua halaman --}}
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-10">
        @yield('content')
    </main>

    {{-- Partial Footer --}}
    @include('partials.footer')

    @stack('scripts')
</body>
</html>