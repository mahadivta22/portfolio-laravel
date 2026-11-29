<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Maha Divta Sembiring — Full-Stack Developer with Front-End focus. Building modern, responsive, and user-friendly digital experiences.">
        <meta name="author" content="Maha Divta Sembiring">

        {{-- Open Graph --}}
        <meta property="og:title" content="{{ $title ?? 'Maha Divta Sembiring — Developer Portfolio' }}">
        <meta property="og:description" content="Full-Stack Developer | Front-End Focus">
        <meta property="og:type" content="website">

        <title>{{ $title ?? 'Maha Divta Sembiring — Developer Portfolio' }}</title>

        {{-- Google Fonts: Plus Jakarta Sans --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        {{-- Vite — CSS & JS --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen antialiased" style="background-color: var(--color-bg-base); color: var(--color-text-secondary);">

        {{-- Navbar --}}
        <x-layout.navbar />

        {{-- Main Content --}}
        <main>
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <x-layout.footer />

    </body>
</html>
