<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>HHomies Doc</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind přes CDN – jednoduché použití --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

<header class="bg-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-pink-400"></div>
            <span class="font-bold text-lg">HHomies Doc</span>
        </a>

        <nav class="flex items-center gap-4 text-sm">
    @auth
        <a href="{{ route('dokumenty.vydaje') }}" class="hover:text-pink-500">Dokumenty &amp; výdaje</a>
        <a href="{{ route('domacnost.rodina') }}" class="hover:text-pink-500">Domácnost &amp; rodina</a>
        <a href="{{ route('deti.aktivity') }}" class="hover:text-pink-500">Děti &amp; aktivity</a>

        <span class="text-xs text-slate-500 ml-4">
            Přihlášen(a): <strong>{{ Auth::user()->name }}</strong>
        </span>

        <form method="POST" action="{{ route('logout') }}" class="ml-2">
            @csrf
            <button type="submit"
                    class="px-4 py-2 rounded-full border border-slate-300 text-slate-600 hover:bg-slate-100 text-xs">
                Odhlásit se
            </button>
        </form>
    @else
        <a href="{{ route('login') }}"
           class="ml-4 px-4 py-2 rounded-full border border-pink-500 text-pink-600 hover:bg-pink-50 text-xs">
            Přihlásit se
        </a>
        <a href="{{ route('register') }}"
           class="px-4 py-2 rounded-full bg-pink-500 text-white hover:bg-pink-600 text-xs">
            Registrovat
        </a>
    @endauth
</nav>
    </div>
</header>

<main class="flex-1">
    @yield('content')
</main>

<footer class="bg-white border-t mt-8">
    <div class="max-w-6xl mx-auto px-4 py-4 text-xs text-slate-500 flex justify-between">
        <span>© {{ date('Y') }} HHomies Doc</span>
        <span>Archiv domácnosti přehledně a bez stresu</span>
    </div>
</footer>

</body>
</html>
