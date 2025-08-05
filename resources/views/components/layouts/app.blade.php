<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
        @vite('resources/css/app.css')

        @livewireStyles()
    </head>
    <body class="font-sans text-gray-800">

        <!-- Navbar -->
        <header class="bg-white mb-10 shadow-md">
            <div class="max-w-7xl mx-auto flex justify-between items-center px-4 py-2">
                <!-- Logo -->
                <div>
                    <a href="{{ route('home') }}" class="flex items-center space-x-1">
                        <img src="https://papuabaratdayaprov.go.id/assets/source/Logo_Papua_Barat_Daya.png" alt="Logo" class="h-8 md:h-11">
                        <img src="https://optika.id/wp-content/uploads/202405/logopupr.png" alt="Logo" class="h-10 md:h-14">
                    </a>
                </div>

                <!-- Icons -->
                <button class="flex space-x-4 items-center text-base hover:text-[#f2c750]">
                    <a href="{{ route('filament.admin.auth.login') }}">Sign In</a>
                </button>
            </div>
        </header>

        <!-- Main Section -->
        <div class="px-4 md:px-0 max-w-lg mx-auto">
            {{ $slot }}
        </div>

        @livewireScripts()
    </body>
</html>
