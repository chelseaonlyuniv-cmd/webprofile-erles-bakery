<x-layouts.app
    title="Tentang & Cerita Dapur – Erles Bakery Malang"
    :site="$site"
>
    {{-- 1. HERO ABOUT --}}
    <section class="pt-4 pb-10 sm:pt-8 sm:pb-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-8 text-center" data-reveal>
            <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark shadow-xs">
                Tentang Kami
            </span>
            <span class="mt-2 block text-xs font-extrabold uppercase tracking-[0.2em] text-erles-red">
                {{ $site['established_note'] }}
            </span>
            <h1 class="mt-2 font-display text-5xl sm:text-7xl lg:text-8xl leading-[0.94] text-erles-dark">
                Neighborhood Bakery With A Soft Spot
            </h1>
            <p class="mt-4 mx-auto max-w-2xl text-sm sm:text-base leading-relaxed text-erles-muted">
                Kami memanggang kehangatan klasik dengan sepenuh hati, diracik langsung oleh tangan pengrajin lokal dalam kelompok kecil (<em class="font-semibold text-erles-dark">small batches</em>) setiap subuh pukul 04.00 WIB di dapur Lowokwaru, Kota Malang.
            </p>
        </div>
    </section>

    {{-- 2. FOUNDER NOTE & PORTRAIT --}}
    <section class="py-8 sm:py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div data-reveal class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md">
                        <div class="overflow-hidden rounded-[32px] border-4 border-white bg-erles-wheat shadow-xl aspect-4/4">
                            <img src="https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=800&q=85"
                                 alt="Dapur Artisan Bu Erni Lestari"
                                 class="h-full w-full object-cover">
                        </div>
                        <div class="absolute -bottom-3 left-5 inline-flex items-center gap-2 rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1.5 text-xs font-extrabold text-erles-dark shadow-md">
                            <span>✨ Dapur Artisan Lowokwaru, Malang</span>
                        </div>
                    </div>
                </div>

                <div data-reveal class="lg:col-span-7">
                    <div class="rounded-[32px] border border-erles-dark/15 bg-erles-card p-6 sm:p-10 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-erles-soft-yellow px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark border border-erles-dark/15">
                                Founder Note
                            </span>
                            <span class="text-erles-red text-lg">♥</span>
                        </div>

                        <blockquote class="mt-4 font-display text-3xl sm:text-4xl leading-[1.06] text-erles-dark">
                            “Saya ingin Erles Bakery menjadi dapur hangat yang selalu Anda rindukan: penuh kejujuran rasa dan sentuhan personal.”
                        </blockquote>

                        <p class="mt-4 text-sm sm:text-[15px] leading-relaxed text-erles-muted">
                            Bagi kami, membuat roti bukan sekadar mencampur tepung dan air. Itu berarti merasakan elastisitas adonan dengan sentuhan tangan, memilih kentang kukus lokal terbaik dari Malang, merawat ragi alami sourdough setiap hari, dan menolak jalan pintas bahan pengawet demi menghadirkan roti serta donat yang layak dikenang di meja makan keluarga Anda.
                        </p>

                        <div class="mt-6 pt-5 border-t border-erles-dark/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <strong class="block text-sm font-extrabold uppercase tracking-wider text-erles-dark">
                                    {{ $site['founder'] }}
                                </strong>
                                <span class="text-xs text-erles-muted">
                                    {{ $site['founder_role'] }} • {{ $site['address_short'] }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-wider text-erles-red">
                                <span>Baked By Hand</span>
                                <span>•</span>
                                <span>No Preservatives</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. THREE ARTISAN CRAFT PILLARS --}}
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div data-reveal class="text-center max-w-2xl mx-auto mb-8">
                <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                    Keahlian Dapur
                </span>
                <h2 class="mt-3 font-display text-4xl sm:text-6xl leading-none text-erles-dark">
                    Sentuhan Tangan Pengrajin Roti
                </h2>
                <p class="mt-2 text-sm text-erles-muted">
                    Tiga pilar produk utama yang menjadi identitas rasa Erles Bakery di Kota Malang.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($artisanPillars as $pillar)
                    <div data-reveal class="overflow-hidden rounded-3xl border border-erles-dark/12 bg-erles-card shadow-xs flex flex-col">
                        <div class="relative aspect-4/3 overflow-hidden bg-erles-wheat">
                            <img src="{{ $pillar['image'] }}"
                                 alt="{{ $pillar['title'] }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover">
                            <span class="absolute top-3 left-3 rounded-full bg-erles-yellow border border-erles-dark/20 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-erles-dark">
                                {{ $pillar['tag'] }}
                            </span>
                        </div>
                        <div class="p-5 sm:p-6">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-erles-red">{{ $pillar['role'] }}</span>
                            <h3 class="mt-1 text-lg font-extrabold text-erles-dark">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-xs sm:text-sm leading-relaxed text-erles-muted">{{ $pillar['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. KOMITMEN RASA & DAILY TIMELINE --}}
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div data-reveal class="rounded-[32px] bg-erles-dark text-erles-bg p-6 sm:p-10 lg:p-12 shadow-lg">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="inline-block rounded-full bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                        Ritual Harian Dapur
                    </span>
                    <h2 class="mt-3 font-display text-4xl sm:text-5xl text-erles-bg">
                        Dedikasi di Balik Setiap Panggangan
                    </h2>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach ($stats as $stat)
                        <div class="rounded-2xl border border-white/12 bg-white/7 p-5 text-center">
                            <span class="font-display text-4xl text-erles-yellow block leading-none">{{ $stat['num'] }}</span>
                            <strong class="mt-2 block text-sm font-extrabold text-white">{{ $stat['label'] }}</strong>
                            <p class="mt-1.5 text-xs leading-relaxed text-erles-bg/75">{{ $stat['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner :site="$site" />
</x-layouts.app>
