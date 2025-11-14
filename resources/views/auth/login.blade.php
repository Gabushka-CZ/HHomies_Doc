@extends('layouts.app')

@section('content')
<section class="max-w-md mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-4">Přihlášení</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm mb-1">E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm"
                   required>
        </div>

        <div>
            <label class="block text-sm mb-1">Heslo</label>
            <input type="password" name="password"
                   class="w-full border rounded-lg px-3 py-2 text-sm"
                   required>
        </div>

        <div class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="remember" id="remember"
                   class="w-4 h-4">
            <label for="remember">Zapamatovat přihlášení</label>
        </div>

        <button type="submit"
                class="w-full mt-2 px-4 py-2 rounded-full bg-pink-500 text-white text-sm font-semibold hover:bg-pink-600">
            Přihlásit se
        </button>

        <p class="text-xs text-slate-500 mt-3">
            Nemáš ještě účet?
            <a href="{{ route('register') }}" class="text-pink-500">Zaregistrovat se</a>
        </p>
    </form>
</section>
@endsection
