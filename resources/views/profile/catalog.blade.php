<x-layouts.app
    title="Katalog Produk & Menu – Erles Bakery Malang"
    :site="$site"
>
    {{-- 1. HERO CATALOG --}}
    <section class="pt-4 pb-6 sm:pt-8 sm:pb-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-8 text-center" data-reveal>
            <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark shadow-xs">
                Katalog Produk
            </span>
            <h1 class="mt-3 font-display text-5xl sm:text-7xl leading-[0.95] text-erles-dark">
                Koleksi Panggangan Harian Dapur Erles
            </h1>
            <p class="mt-3 mx-auto max-w-2xl text-sm sm:text-base text-erles-muted">
                Seluruh roti manis, donat kentang kukus Malang, roti sourdough ragi alami, dan paket hampers dipanggang segar mulai pukul 04.00 WIB tanpa pengawet sintetis.
            </p>
        </div>
    </section>

    {{-- 2. INTERACTIVE SEARCH & FILTER SHOWCASE --}}
    <section class="py-4 sm:py-8" data-filter-root>
        <div class="mx-auto max-w-6xl px-4 sm:px-8">

            {{-- Search & Category Bar --}}
            <div data-reveal class="rounded-3xl border border-erles-dark/12 bg-erles-card p-4 sm:p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    {{-- Search Box --}}
                    <div class="relative w-full md:max-w-xs">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-erles-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input type="search"
                               data-catalog-search
                               placeholder="Cari roti abon, donat, sourdough..."
                               aria-label="Cari produk di katalog"
                               class="w-full rounded-full border border-erles-dark/15 bg-erles-bg/70 pl-10 pr-4 py-2.5 text-xs sm:text-sm font-semibold text-erles-dark placeholder:text-erles-muted/75 focus:border-erles-red focus:outline-none">
                    </div>

                    {{-- Count Badge --}}
                    <span data-catalog-count class="text-xs font-extrabold uppercase tracking-wider text-erles-muted">
                        {{ count($products) }} Produk Ditampilkan
                    </span>
                </div>

                {{-- Horizontal Category Filter Pills --}}
                <div class="mt-4 flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                    @foreach ($categories as $cat)
                        <button type="button"
                                data-category-btn="{{ $cat }}"
                                class="shrink-0 rounded-full border border-erles-dark/15 px-4 py-2 text-xs font-extrabold uppercase tracking-wider transition {{ $loop->first ? 'bg-erles-dark text-white shadow-md' : 'bg-erles-card text-erles-dark hover:bg-erles-wheat' }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Product Cards Grid --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            {{-- Empty State --}}
            <div data-empty-catalog class="hidden mt-8 rounded-3xl border border-erles-dark/15 bg-erles-card p-10 text-center">
                <span class="text-3xl block mb-2">🥐</span>
                <strong class="block text-base font-extrabold text-erles-dark">Produk tidak ditemukan</strong>
                <p class="mt-1 text-xs sm:text-sm text-erles-muted">
                    Coba kata kunci pencarian lain atau pilih kategori "Semua" untuk melihat seluruh koleksi dapur kami.
                </p>
            </div>
        </div>
    </section>

    <x-cta-banner :site="$site" />
</x-layouts.app>
