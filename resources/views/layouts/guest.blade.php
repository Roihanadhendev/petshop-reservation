<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ filled($title ?? null) ? $title : 'Petshop - Pet Care & Grooming' }}</title>
        <meta name="description" content="Petshop Palembang - Jasa Grooming, Hotel Hewan, dan Kebutuhan Hewan Peliharaan Terlengkap.">
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-white font-sans antialiased">
        {{ $slot }}
        @livewireScripts
    </body>
</html>
