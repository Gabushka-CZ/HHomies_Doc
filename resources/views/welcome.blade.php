@extends('layouts.app')

@section('content')

{{-- Úvodní sekce / hero --}}
<section class="max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8 items-center">
    <div class="space-y-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-pink-500">
            Digitální pořádek v domácnosti
        </p>

        <h1 class="text-3xl md:text-4xl font-bold leading-tight text-slate-900">
            HHomies Doc – chytrý archiv pro
            <span class="text-pink-500">celou domácnost</span>
        </h1>

        <p class="text-sm md:text-base text-slate-700">
            Už žádné hledání smluv, faktur nebo servisních zpráv někde ve skříni.
            HHomies Doc ti pomůže přehledně uložit všechny dokumenty k domácnosti, autu,
            dětem i rodinným výdajům.
        </p>

        <ul class="text-sm md:text-base text-slate-700 space-y-1 list-disc list-inside">
            <li>Archiv smluv (energie, internet, pojištění, nájem, hypotéka…)</li>
            <li>Přehled výdajů domácnosti a aut v čase</li>
            <li>Záznamy o opravách, servisech a technických kontrolách</li>
            <li>Rodinné poznámky – kdo co řešil, s kým a kdy</li>
            <li>Deník pro děti – kroužky, kurzy, platby, poznámky</li>
        </ul>

        <div class="flex flex-wrap gap-3 pt-2">
            <a href="{{ route('login') }}"
               class="px-5 py-2.5 rounded-full bg-pink-500 text-white text-sm font-semibold hover:bg-pink-600">
                Přihlásit se do portálu
            </a>

            <a href="#jak-funguje"
               class="px-5 py-2.5 rounded-full border border-slate-300 text-slate-700 text-sm hover:bg-slate-50">
                Jak HHomies Doc funguje?
            </a>
        </div>
    </div>

    {{-- Obrázek HHomies Doc --}}
    <div class="flex justify-center">
        <img src="{{ asset('images/Foto HHomies.jpg') }}"
             alt="Ukázka aplikace HHomies Doc na notebooku"
             class="w-full max-w-xs md:max-w-sm rounded-3xl shadow-md object-cover border border-slate-100">
    </div>
</section>

{{-- Sekce "Jak HHomies Doc funguje" --}}
<section id="jak-funguje" class="border-t bg-pink-50 mt-8">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-xl md:text-2xl font-bold mb-6 text-slate-900">
            Jak HHomies Doc funguje?
        </h2>

        <div class="grid gap-4 md:gap-6 md:grid-cols-3 text-sm">
            <div class="p-4 rounded-2xl bg-white shadow-sm border border-pink-100">
                <p class="font-semibold mb-2 text-slate-900">1. Doplníš pár informací</p>
                <p class="text-slate-700">
                    Datum, částku, kontakt na firmu a kdy to máš zkontrolovat příště –
                    jen to, co opravdu potřebuješ.
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-white shadow-sm border border-pink-100">
                <p class="font-semibold mb-2 text-slate-900">2. Přidáš dokument</p>
                <p class="text-slate-700">
                    Nahraješ smlouvu, fakturu nebo fotku papíru a přiřadíš ji ke kategorii
                    (domácnost, auto, děti…).
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-white shadow-sm border border-pink-100">
                <p class="font-semibold mb-2 text-slate-900">3. Máš přehled kdykoliv</p>
                <p class="text-slate-700">
                    Rychle zjistíš, kolik co stálo, kdy se to naposledy řešilo
                    a co je potřeba udělat teď.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Spodní tři růžové obdélníčky / oblasti --}}
<section class="w-full py-10 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <p class="text-center text-sm font-semibold text-pink-500 mb-1">
            Co v HHomies Doc najdeš
        </p>
        <h2 class="text-center text-xl font-bold text-slate-900 mb-8">
            Jedno místo pro všechny důležité oblasti
        </h2>

        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 text-center">

            {{-- Obdélník 1 – Dokumenty domácnosti --}}
            <div class="icon-card flex flex-col items-center gap-2 p-6 rounded-2xl bg-pink-100 hover:bg-pink-200 transition-transform cursor-pointer">
                
                {{-- SVG ikona HOME --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house-plus-icon lucide-house-plus"><path d="M12.35 21H5a2 2 0 0 1-2-2v-9a2 2 0 0 1 .71-1.53l7-6a2 2 0 0 1 2.58 0l7 6A2 2 0 0 1 21 10v2.35"/><path d="M14.8 12.4A1 1 0 0 0 14 12h-4a1 1 0 0 0-1 1v8"/><path d="M15 18h6"/><path d="M18 15v6"/></svg>

                <p class="text-sm font-semibold text-slate-900">Dokumenty domácnosti</p>
                <p class="text-xs text-slate-700">Smlouvy, faktury, revize…</p>
            </div>

            {{-- Obdélník 2 – Rodina & aktivity --}}
            <div class="icon- card flex flex-col items-center gap-2 p-6 rounded-2xl bg-pink-100 hover:bg-pink-200 transition-transform cursor-pointer">

                {{-- SVG ikona USERS --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-icon lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg>

                <p class="text-sm font-semibold text-slate-900">Rodina & aktivity</p>
                <p class="text-xs text-slate-700">Kroužky, akce, platby…</p>
            </div>

            {{-- Obdélník 3 – Auto & servis --}}
            <div class=" icon card flex flex-col items-center gap-2 p-6 rounded-2xl bg-pink-100 hover:bg-pink-200 transition-transform cursor-pointer">

                {{-- SVG ikona CAR --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-car-front-icon lucide-car-front"><path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"/><path d="M7 14h.01"/><path d="M17 14h.01"/><rect width="18" height="8" x="3" y="10" rx="2"/><path d="M5 18v2"/><path d="M19 18v2"/></svg>

                <p class="text-sm font-semibold text-slate-900">Servis & auto</p>
                <p class="text-xs text-slate-700">STK, servis, náklady…</p>
            </div>

        </div>
    </div>
</section>

<

@endsection