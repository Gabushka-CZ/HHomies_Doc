<!DOCTYPE html>
<html lang="cs">
<head>

    <meta charset="UTF-8">
    {{-- Responzivita pro mobily --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HHomies Doc</title>
    {{-- Alpine.js pro drobnou interaktivitu --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    {{-- Vite + Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Kostra stránky: pozadí, barva textu, výška, flex ve sloupci --}}
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">
    
    <x-header />
    <main class="flex-1">
        @yield('content')
    </main>
    <x-footer />

    
</body>
</html>
