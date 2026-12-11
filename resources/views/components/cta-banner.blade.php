@props([
    'site' => [],
])

<section class="py-10 sm:py-14">
    <div class="mx-auto max-w-6xl px-4 sm:px-8">
        <div data-reveal class="relative overflow-hidden rounded-[36px] border-2 border-erles-dark/15 bg-erles-soft-yellow px-6 py-10 sm:px-12 sm:py-12 shadow-[0_18px_45px_-15px_rgba(74,46,23,0.2)]">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-6">
                {{-- Left Tilted Bread Photo (Desktop) --}}
                <div class="hidden lg:flex lg:col-span-3 justify-center">
                    <div class="w-40 h-40 -rotate-6 overflow-hidden rounded-3xl border-4 border-white shadow-lg bg-erles-wheat">
                        <img src="https://images.unsplash.com/photo-1589367920969-ab8e050bbb04?auto=format&fit=crop&w=400&q=80"
                             alt="Artisan Sourdough Erles Bakery"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    </div>
                </div>

                {{-- Center Content --}}
                <div class="lg:col-span-6 text-center">
                    <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                        Dapur Artisan Malang
                    </span>
                    <h2 class="mt-3 font-display text-4xl sm:text-5xl leading-[0.98] text-erles-dark">
                        Let’s Get A Freshly Baked Loaf & Donut Today
                    </h2>
                    <p class="mt-2.5 text-xs sm:text-sm leading-relaxed text-erles-muted max-w-lg mx-auto">
                        Dipanggang segar setiap subuh pukul 04.00 WIB oleh {{ $site['founder'] ?? 'Bu Erni Lestari' }} di Lowokwaru, Kota Malang. Tanpa pengawet sintetis, hangat untuk keluarga Anda.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('profile.catalog') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-erles-dark px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-md transition hover:bg-erles-red">
                            <span>Jelajahi Katalog</span>
                            <span>→</span>
                        </a>
                        <a href="{{ $site['whatsapp_url'] ?? 'https://wa.me/6282145346270' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-full border-2 border-erles-dark/25 bg-erles-card px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-erles-dark transition hover:bg-white">
                            <span>Hubungi WhatsApp</span>
                        </a>
                    </div>
                </div>

                {{-- Right Tilted Pastry Photo (Desktop) --}}
                <div class="hidden lg:flex lg:col-span-3 justify-center">
                    <div class="w-40 h-40 rotate-6 overflow-hidden rounded-3xl border-4 border-white shadow-lg bg-erles-wheat">
                        <img src="https://images.unsplash.com/photo-1551106652-a5bcf4b29ab6?auto=format&fit=crop&w=400&q=80"
                             alt="Donat Kentang Erles Bakery"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
