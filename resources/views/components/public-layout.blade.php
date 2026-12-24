@props(['title' => 'PT Indoparts - Quality Parts for Smart People'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <!-- Meta Description & SEO Mobile -->
    <meta name="description" content="Sistem Informasi dan Profil Perusahaan PT Indoparts - Quality Parts for Smart People">
    <meta name="theme-color" content="#1F2A5C">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-brand-gray text-slate-800 antialiased min-h-screen flex flex-col selection:bg-brand-sky selection:text-white">

    <!-- Navbar Publik -->
    <x-public-navbar />

    <!-- Konten Utama -->
    <main id="main-content" class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer Publik -->
    <x-public-footer />

</body>
</html>

