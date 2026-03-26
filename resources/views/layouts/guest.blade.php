<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo-fee.jpg') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            <!-- Arrière-plan Forum Immersion -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/forum-bg.png') }}" class="w-full h-full object-cover" alt="Background">
                <div class="absolute inset-0 bg-primary/20 backdrop-blur-[1px]"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-primary/10"></div>
            </div>
            <div class="z-10 mb-10 transform hover:scale-105 transition duration-500">
                <a href="/">
                    <x-application-logo />
                </a>
            </div>

            <div class="z-10 w-full sm:max-w-md px-8 py-10 bg-white shadow-[0_20px_50px_rgba(27,20,100,0.15)] overflow-hidden sm:rounded-3xl border border-primary/5 relative">
                <div class="mb-8 text-center">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight uppercase">Bienvenue !</h2>
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-widest mt-1">Gérez votre forum</p>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
