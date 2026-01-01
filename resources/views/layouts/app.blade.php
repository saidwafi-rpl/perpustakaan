<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan') }}</title>

    <!-- Fonts (boleh dipakai) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- Navbar --}}
    @include('layouts.navigation')

    {{-- Header --}}
    @isset($header)
        <div class="bg-light border-bottom mb-4">
            <div class="container py-3">
                <h4 class="mb-0">{{ $header }}</h4>
            </div>
        </div>
    @endisset

    {{-- Content --}}
    <main class="container">
        {{ $slot }}
    </main>

</body>
</html>
