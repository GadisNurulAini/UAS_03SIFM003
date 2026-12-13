<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @include('partials.tailwind')
</head>
<body class="flex min-h-screen flex-col">

<nav class="border-b border-laut-100 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-extrabold text-laut-900">
            <i class="bi bi-water text-laut-500"></i> {{ config('app.name') }}
        </a>
        <div class="flex gap-5 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-laut-700">Beranda</a>
            <a href="{{ route('home') }}#destinasi" class="hover:text-laut-700">Destinasi</a>
            <a href="{{ route('home') }}#kontak" class="hover:text-laut-700">Kontak</a>
        </div>
    </div>
</nav>

<main class="flex-1">
    @yield('content')
</main>

<footer class="mt-auto bg-laut-900 py-4 text-sm text-laut-200">
    <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-2 px-4">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
    </div>
</footer>

@stack('scripts')
</body>
</html>