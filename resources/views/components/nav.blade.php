<nav class="flex items-center gap-4 text-sm">
    @auth
        <x-nav-auth />
    @else
        <x-nav-guest />
    @endauth
</nav>