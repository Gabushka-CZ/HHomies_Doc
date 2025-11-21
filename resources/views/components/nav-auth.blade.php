<!-- Navigace pro přihlášeného uživatele -->
<a href="{{ route('dokumenty.vydaje') }}" class="hover:text-pink-500">
    Dokumenty &amp; výdaje
</a>

<a href="{{ route('domacnost.rodina') }}" class="hover:text-pink-500">
    Domácnost &amp; rodina
</a>

<a href="{{ route('deti.aktivity') }}" class="hover:text-pink-500">
    Děti &amp; aktivity
</a>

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