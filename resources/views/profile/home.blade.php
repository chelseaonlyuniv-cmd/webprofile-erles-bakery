<x-layouts.app
    title="Erles Bakery Malang – Profil Resmi Roti, Sourdough & Donat Kentang"
    :site="$site"
>
    {{-- 1. HERO SECTION --}}
    <section class="pt-3 pb-12 sm:pt-6 sm:pb-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">

            {{-- Live Kitchen Status Badge --}}
            <div class="flex justify-center mb-4">
                <div data-kitchen-status class="inline-flex items-center gap-2 rounded-full border border-erles-dark/15 bg-erles-card px-4 py-1.5 text-xs font-bold text-erles-dark shadow-xs">
                    <span data-status-dot class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span data-status-label>{{ $site['hours'] }}</span>
                </div>
            </div>

            {{-- Giant Centered Display Title + Tilted Stamp --}}
            <div class="relative mx-auto max-w-4xl text-center">
                <h1 class="font-display text-[58px] xs:text-[68px] sm:text-[96px] lg:text-[124px] leading-[0.9] tracking-tight">
                    <span class="text-erles-red">Freshly Baked</span>
                    <span class="text-erles-dark"> Goods</span>
                    <br>
                    <span class="text-erles-dark">Every Day</span>
                </h1>

                <div class="mt-3 sm:mt-0 sm:absolute sm:-bottom-1 sm:right-8 lg:right-14 inline-block -rotate-6 sm:-rotate-14 rounded-full border-2 border-erles-dark bg-erles-yellow px-4 py-1 shadow-md">
                    <span class="font-display text-xl sm:text-2xl tracking-wide text-erles-dark leading-none block">
                        homemade bakery
                    </span>
                </div>
            </div>

            {{-- 3-Part Hero Showcase --}}
            <div data-reveal class="mt-7 sm:mt-10 grid grid-cols-1 lg:grid-cols-12 items-center gap-6 lg:gap-8">
                <div class="lg:col-span-3 text-center lg:text-left order-2 lg:order-1">
                    <p class="text-sm leading-relaxed text-erles-muted">
                        Dapur rumahan <strong class="text-erles-dark">{{ $site['founder'] }}</strong> ({{ $site['instagram_handle'] }}) di Lowokwaru, Kota Malang. Setiap pukul 04.00 subuh kami memanggang roti manis, sourdough fermentasi 24 jam, donat kentang lokal segar, dan hampers istimewa tanpa pengawet sintetis.
                    </p>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2">
                    <div class="overflow-hidden rounded-[32px] sm:rounded-[40px] border-4 border-white bg-erles-wheat shadow-[0_20px_50px_rgba(74,46,23,0.18)] aspect-16/10 sm:aspect-16/9">
                        <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1200&q=85"
                             alt="Panggangan Segar Erles Bakery Malang"
                             class="h-full w-full object-cover transition duration-700 hover:scale-105">
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col items-center lg:items-end gap-4 order-3">
                    <div class="flex items-center gap-2.5 text-xs font-extrabold tracking-widest uppercase text-erles-dark">
                        <span>FRESH</span>
                        <span class="text-erles-red">•</span>
                        <span>HALAL</span>
                        <span class="text-erles-red">•</span>
                        <span>ARTISAN</span>
                    </div>

                    <div class="flex flex-wrap justify-center lg:justify-end gap-2.5">
                        <a href="{{ route('profile.catalog') }}"
                           class="inline-flex items-center gap-2.5 rounded-full bg-erles-dark px-7 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-lg transition hover:bg-erles-red">
                            <span>Lihat Katalog</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="{{ route('profile.about') }}"
                           class="inline-flex items-center gap-2 rounded-full border-2 border-erles-dark/25 bg-erles-card px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-erles-dark transition hover:bg-erles-wheat">
                            <span>Cerita Dapur</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. QUICK STATS STRIP --}}
    <section class="py-4">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div data-reveal class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($stats as $stat)
                    <div class="rounded-3xl border border-erles-dark/12 bg-erles-card p-4 sm:p-5 text-center shadow-xs">
                        <span class="font-display text-3xl sm:text-4xl text-erles-red block leading-none">{{ $stat['num'] }}</span>
                        <strong class="mt-1.5 block text-xs sm:text-sm font-extrabold text-erles-dark">{{ $stat['label'] }}</strong>
                        <p class="mt-1 text-[11.5px] leading-snug text-erles-muted hidden sm:block">{{ $stat['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. FEATURED CATALOG SECTION --}}
    <section class="py-12 sm:py-16" data-filter-root>
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div data-reveal class="text-center max-w-2xl mx-auto">
                <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark shadow-xs">
                    Menu Unggulan
                </span>
                <h2 class="mt-3 font-display text-4xl sm:text-6xl leading-[0.98] text-erles-dark">
                    A Little Taste of Everything We Bake
                </h2>
                <p class="mt-2 text-sm text-erles-muted">
                    Koleksi roti manis, donat kentang asli Malang, sourdough, dan hampers favorit pelanggan kami.
                </p>
            </div>

            {{-- Category Filter Tabs --}}
            <div data-reveal class="mt-6 flex items-center justify-start sm:justify-center gap-2 overflow-x-auto no-scrollbar pb-2">
                @foreach (['Semua', 'Roti Manis', 'Donat Kentang', 'Sourdough & Artisan', 'Hampers'] as $tab)
                    <button type="button"
                            data-category-btn="{{ $tab }}"
                            class="shrink-0 rounded-full border border-erles-dark/15 px-4 py-2 text-xs font-extrabold uppercase tracking-wider transition {{ $loop->first ? 'bg-erles-dark text-white shadow-md' : 'bg-erles-card text-erles-dark hover:bg-erles-wheat' }}">
                        {{ $tab === 'Semua' ? 'Semua Koleksi' : $tab }}
                    </button>
                @endforeach
            </div>

            {{-- Product Grid --}}
            <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div data-empty-catalog class="hidden mt-8 rounded-3xl border border-erles-dark/15 bg-erles-card p-8 text-center">
                <p class="text-sm font-bold text-erles-muted">Lihat halaman Katalog Lengkap untuk varian kategori ini.</p>
            </div>

            <div data-reveal class="mt-9 text-center">
                <a href="{{ route('profile.catalog') }}"
                   class="inline-flex items-center gap-2 rounded-full border-2 border-erles-dark bg-erles-card px-7 py-3 text-xs font-extrabold uppercase tracking-wider text-erles-dark transition hover:bg-erles-dark hover:text-white">
                    <span>Lihat Seluruh 12+ Koleksi Katalog</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 4. TWIN SPECIALTY SHOWCASE CARDS --}}
    <section class="py-4 sm:py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div data-reveal class="overflow-hidden rounded-[32px] border border-erles-dark/15 bg-erles-soft-yellow p-6 sm:p-8 flex flex-col justify-between gap-6 shadow-sm">
                    <div>
                        <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-widest text-erles-dark">
                            Hantaran & Acara
                        </span>
                        <h3 class="mt-3 font-display text-4xl sm:text-5xl leading-none text-erles-dark">
                            Hampers & Loyang Keluarga
                        </h3>
                        <p class="mt-2 text-sm text-erles-muted">
                            Tersedia paket hampers kue kering butter Wisman & Roti Abon loyang besar 40 × 40 cm lengkap kartu ucapan tulisan tangan.
                        </p>
                        <a href="{{ route('profile.catalog') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-erles-dark px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-erles-red transition">
                            <span>Lihat Koleksi Hampers</span>
                        </a>
                    </div>
                    <div class="overflow-hidden rounded-2xl aspect-16/9 border-2 border-white shadow-sm">
                        <img src="https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=700&q=80"
                             alt="Koleksi Roti & Hampers Erles Bakery"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    </div>
                </div>

                <div data-reveal class="overflow-hidden rounded-[32px] border border-erles-dark/15 bg-erles-wheat p-6 sm:p-8 flex flex-col justify-between gap-6 shadow-sm">
                    <div>
                        <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-widest text-erles-dark">
                            Panggangan Harian
                        </span>
                        <h3 class="mt-3 font-display text-4xl sm:text-5xl leading-none text-erles-dark">
                            Fresh Daily Since 04.00 WIB
                        </h3>
                        <p class="mt-2 text-sm text-erles-muted">
                            Sourdough ragi alami fermentasi 24 jam & donat kentang kukus lokal Malang yang empuk alami hingga keesokan hari.
                        </p>
                        <a href="{{ route('profile.about') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-erles-dark px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-erles-red transition">
                            <span>Kenali Proses Kami</span>
                        </a>
                    </div>
                    <div class="overflow-hidden rounded-2xl aspect-16/9 border-2 border-white shadow-sm">
                        <img src="https://images.unsplash.com/photo-1589367920969-ab8e050bbb04?auto=format&fit=crop&w=700&q=80"
                             alt="Sourdough Segar Erles Bakery"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. WHY ERLES (STORY & 4 PILLARS) --}}
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div class="rounded-[32px] border border-erles-dark/12 bg-erles-card p-6 sm:p-10 lg:p-12 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <div data-reveal class="lg:col-span-5">
                        <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                            Mengapa Erles Bakery
                        </span>
                        <h2 class="mt-3 font-display text-4xl sm:text-5xl leading-[1.02] text-erles-dark">
                            Freshly Made With Care, Thoughtfully Baked For Everyday Moments
                        </h2>
                        <blockquote class="mt-5 rounded-2xl border-l-4 border-erles-red bg-erles-bg/80 p-4 text-sm italic leading-relaxed text-erles-dark">
                            “Memanggang adalah tentang menyatukan orang-orang terkasih lewat aroma kehangatan roti yang jujur. Kami meracik setiap adonan dengan tangan sendiri di Lowokwaru sejak subuh tanpa pengawet sintetis.”
                            <footer class="mt-2 not-italic text-xs font-extrabold text-erles-red">
                                — {{ $site['founder'] }}, {{ $site['founder_role'] }}
                            </footer>
                        </blockquote>
                    </div>

                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        @foreach ($whyPillars as $pillar)
                            <div data-reveal class="rounded-2xl border border-erles-dark/10 bg-erles-bg/55 p-5">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-erles-yellow border border-erles-dark/20 font-display text-xl text-erles-dark">
                                    {{ $pillar['num'] }}
                                </span>
                                <h3 class="mt-3 text-base font-extrabold text-erles-dark">{{ $pillar['title'] }}</h3>
                                <p class="mt-1.5 text-xs sm:text-[13px] leading-relaxed text-erles-muted">{{ $pillar['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. MARQUEE TICKER BANNER --}}
    <div class="overflow-hidden border-y-2 border-erles-dark bg-erles-dark py-3.5 text-erles-yellow select-none">
        <div class="erles-marquee-track">
            @for ($i = 0; $i < 6; $i++)
                <div class="flex items-center gap-5 px-3 font-display text-2xl sm:text-3xl tracking-wider uppercase">
                    <span>Freshly Baked Goods</span>
                    <span class="text-erles-red">★</span>
                    <span>Artisan Sourdough 24H</span>
                    <span class="text-erles-red">★</span>
                    <span>Donat Kentang Malang</span>
                    <span class="text-erles-red">★</span>
                    <span>Special Hampers Box</span>
                    <span class="text-erles-red">★</span>
                </div>
            @endfor
        </div>
    </div>

    {{-- 7. VISIT OUR STORE & TESTIMONIALS --}}
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 space-y-10">
            {{-- Store Box --}}
            <div data-reveal class="overflow-hidden rounded-[32px] bg-erles-dark text-erles-bg p-6 sm:p-10 lg:p-12 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7">
                        <span class="inline-block rounded-full bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                            Lokasi Dapur & Toko
                        </span>
                        <h2 class="mt-3 font-display text-4xl sm:text-6xl leading-none text-erles-bg">
                            We Are Waiting For Your Visit in Malang
                        </h2>
                        <p class="mt-3 text-sm sm:text-base text-erles-bg/80">
                            Kunjungi dapur rumahan kami di Lowokwaru, Kota Malang untuk mencium langsung kehangatan panggangan pagi atau hubungi kami melalui WhatsApp resmi.
                        </p>

                        <div class="mt-6 space-y-3 text-xs sm:text-sm">
                            <div class="flex items-start gap-3 rounded-2xl bg-white/8 p-3.5 border border-white/10">
                                <span class="text-erles-yellow text-base">⏰</span>
                                <div>
                                    <strong class="block text-erles-yellow">Jam Operasional Dapur</strong>
                                    <span>{{ $site['hours'] }} ({{ $site['fresh_note'] }})</span>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 rounded-2xl bg-white/8 p-3.5 border border-white/10">
                                <span class="text-erles-yellow text-base">📍</span>
                                <div>
                                    <strong class="block text-erles-yellow">Alamat Lengkap</strong>
                                    <span>{{ $site['address'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ $site['maps_url'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-full bg-erles-yellow px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-erles-dark transition hover:bg-white">
                                <span>Buka Google Maps</span>
                            </a>
                            <a href="{{ route('profile.contact') }}"
                               class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white transition hover:bg-white/20">
                                <span>Detail Kontak & Peta</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="overflow-hidden rounded-3xl border-2 border-white/20 shadow-lg aspect-4/3">
                            <img src="https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=900&q=85"
                                 alt="Suasana Dapur Erles Bakery"
                                 loading="lazy"
                                 class="h-full w-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Testimonials --}}
            <div>
                <div data-reveal class="text-center mb-7">
                    <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                        Kata Pelanggan
                    </span>
                    <h2 class="mt-3 font-display text-4xl sm:text-5xl text-erles-dark">
                        Cerita Hangat dari Meja Makan Pelanggan
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($testimonials as $item)
                        <div data-reveal class="rounded-3xl border border-erles-dark/12 bg-erles-card p-6 flex flex-col justify-between shadow-xs">
                            <div>
                                <div class="flex items-center gap-1 text-erles-red text-sm">
                                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                </div>
                                <blockquote class="mt-3 text-sm leading-relaxed text-erles-dark">
                                    “{{ $item['quote'] }}”
                                </blockquote>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-erles-dark/10">
                                <strong class="block text-xs font-extrabold uppercase tracking-wider text-erles-dark">{{ $item['name'] }}</strong>
                                <span class="text-[11.5px] text-erles-muted">{{ $item['role'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 8. STORIES / CATATAN DAPUR --}}
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div data-reveal class="text-center max-w-2xl mx-auto mb-8">
                <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                    Catatan Dapur
                </span>
                <h2 class="mt-3 font-display text-4xl sm:text-6xl leading-none text-erles-dark">
                    Stories, Recipes & Inspiration From Our Oven
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($stories as $story)
                    <article data-reveal class="group overflow-hidden rounded-3xl border border-erles-dark/12 bg-erles-card flex flex-col shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                        <div class="aspect-16/10 overflow-hidden bg-erles-wheat">
                            <img src="{{ $story['image'] }}"
                                 alt="{{ $story['title'] }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-5 flex grow flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-erles-red">
                                    {{ $story['category'] }} • {{ $story['date'] }}
                                </span>
                                <h3 class="mt-1.5 text-base sm:text-lg font-extrabold leading-snug text-erles-dark group-hover:text-erles-red transition">
                                    <a href="{{ route('profile.story', $story['slug']) }}">{{ $story['title'] }}</a>
                                </h3>
                                <p class="mt-2 text-xs sm:text-[13px] leading-relaxed text-erles-muted line-clamp-3">
                                    {{ $story['excerpt'] }}
                                </p>
                            </div>
                            <a href="{{ route('profile.story', $story['slug']) }}"
                               class="mt-4 inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-erles-dark hover:text-erles-red">
                                <span>Baca Cerita Lengkap</span>
                                <span>↗</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. FAQ ACCORDION --}}
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-3xl px-4 sm:px-8">
            <div data-reveal class="text-center mb-8">
                <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                    FAQ
                </span>
                <h2 class="mt-3 font-display text-4xl sm:text-5xl text-erles-dark">
                    Pertanyaan Seputar Dapur Erles
                </h2>
            </div>

            <div data-faq-list class="space-y-3">
                @foreach ($faqs as $faq)
                    <div data-faq-item data-reveal class="overflow-hidden rounded-2xl border border-erles-dark/15 bg-erles-card shadow-2xs">
                        <button type="button"
                                data-faq-trigger
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left text-sm font-extrabold text-erles-dark hover:bg-erles-wheat/40 transition">
                            <span>{{ $faq['q'] }}</span>
                            <svg data-faq-icon class="h-5 w-5 shrink-0 text-erles-red transition-transform duration-200 {{ $loop->first ? 'rotate-180' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </button>
                        <div data-faq-answer class="{{ $loop->first ? '' : 'hidden' }} px-5 pb-4 text-xs sm:text-sm leading-relaxed text-erles-muted border-t border-erles-dark/8 pt-3">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. CTA BANNER --}}
    <x-cta-banner :site="$site" />
</x-layouts.app>
