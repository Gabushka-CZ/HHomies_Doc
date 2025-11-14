@extends('layouts.app')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-10 items-center">
    <div class="space-y-6">
        <p class="uppercase text-xs tracking-widest text-pink-500 font-semibold">
            Digitální pořádek v domácnosti
        </p>
        <h1 class="text-3xl md:text-4xl font-bold leading-tight">
            HHomies Doc – chytrý archiv pro <span class="text-pink-500">celou domácnost</span>
        </h1>
        <p class="text-sm text-slate-600">
            Už žádné hledání smluv, faktur nebo servisních zpráv někde ve skříni.
            HHomies Doc ti pomůže přehledně uložit všechny dokumenty k domácnosti, autu,
            dětem i rodinným výdajům.
        </p>

        <ul class="text-sm text-slate-700 space-y-2 list-disc list-inside">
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
            <a href="#jak-funguje" class="px-5 py-2.5 rounded-full border text-sm hover:bg-slate-100">
                Jak to funguje?
            </a>
        </div>
    </div>

    <div class="relative">
        <div class="rounded-3xl bg-white shadow-md p-5 flex flex-col gap-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <<img src="{{ asset('images/rodina.jpg') }}"
                        alt="Rodina Novákovi"
                        class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <p class="text-xs font-semibold">Rodina Novákovi</p>
                        <p class="text-[11px] text-slate-500">Domácí panel</p>
                    </div>
                </div>
                <span class="text-[11px] text-slate-400">Dnes</span>
            </div>

            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-2xl bg-pink-50">
                    <p class="font-semibold mb-1">Dokumenty</p>
                    <p class="text-[11px] text-slate-500">34 souborů</p>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50">
                    <p class="font-semibold mb-1">Výdaje</p>
                    <p class="text-[11px] text-slate-500">+ 12 300 Kč / měsíc</p>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50">
                    <p class="font-semibold mb-1">Děti</p>
                    <p class="text-[11px] text-slate-500">3 kroužky tento týden</p>
                </div>
            </div>

            <div class="space-y-2 text-[11px]">
                <p class="uppercase tracking-widest text-slate-400 font-semibold">
                    Nadcházející úkoly
                </p>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between">
                        <span>Technická – auto 1</span>
                        <span class="text-pink-500">za 7 dní</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Kontrola kotle</span>
                        <span class="text-pink-500">příští měsíc</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Platba kroužek – plavání</span>
                        <span class="text-pink-500">do 20. 11.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute -z-10 -top-6 -right-6 w-32 h-32 rounded-3xl bg-pink-100"></div>
        <div class="absolute -z-10 bottom-0 -left-8 w-24 h-24 rounded-full bg-slate-100"></div>
    </div>
</section>

<section id="jak-funguje"
         class="relative border-t mt-10 bg-cover bg-center bg-no-repeat"
         style="background-image: url('{{ asset('images/family1.jpg.png') }}');background-position: center 20%;">

    <!-- Jemný světlý overlay kvůli čitelnosti -->
    <div class="absolute inset-0 bg-white/70"></div>

    <div class="relative max-w-6xl mx-auto px-4 py-16">
        <h2 class="text-xl font-bold mb-8">Jak HHomies Doc funguje?</h2>

        <div class="grid md:grid-cols-3 gap-6 text-sm">

            <div class="p-4 rounded-2xl bg-white shadow">
                <p class="font-semibold mb-1">1. Doplníš pár informací</p>
                <p class="text-slate-600">
                    Datum, částku, kontakt na firmu, kdy to máš zkontrolovat příště –
                    jen to, co opravdu potřebuješ.
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-white shadow">
                <p class="font-semibold mb-1">2. Přidáš dokument</p>
                <p class="text-slate-600">
                    Můžeš nahrát smlouvu, fakturu nebo fotku papíru a přiřadit ji ke kategorii
                    (domácnost, auto, děti…).
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-white shadow">
                <p class="font-semibold mb-1">3. Máš přehled kdykoliv</p>
                <p class="text-slate-600">
                    Rychle zjistíš, kolik co stálo, kdy se to naposledy řešilo
                    a co je potřeba udělat teď.
                </p>
            </div>

        </div>
    </div>
</section>
@endsection
