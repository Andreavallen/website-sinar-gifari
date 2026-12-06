<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CV. Sinar Gifari - Toko Buku & ATK')</title>
    
    {{-- Tailwind CSS CDN (untuk development tanpa npm) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Vite (untuk production dengan npm) --}}
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback CSS jika Vite tidak tersedia --}}
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif

    {{-- Custom CSS untuk styling Gramedia --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <style>
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #0066cc;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0052a3;
        }
    </style>
</head>
<body class="bg-gray-50">
    @include('components.navbar')

    <main class="min-h-screen">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 mx-4 mt-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mx-4 mt-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('components.footer')
    
    {{-- Fallback JS saat Vite tidak tersedia --}}
    @if (!file_exists(public_path('build/manifest.json')))
        <script src="{{ asset('js/app.js') }}"></script>
    @endif
</body>
</html>
