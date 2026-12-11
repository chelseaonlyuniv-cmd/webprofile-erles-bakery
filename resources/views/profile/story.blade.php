<x-layouts.app
    :title="$story['title'] . ' – Erles Bakery Malang'"
    :description="$story['excerpt']"
    :site="$site"
>
    <article class="pt-4 pb-12 sm:pt-8 sm:pb-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-8">
            <a href="{{ route('profile.home') }}"
               class="inline-flex items-center gap-2 rounded-full border border-erles-dark/15 bg-erles-card px-4 py-2 text-xs font-extrabold text-erles-dark hover:bg-erles-wheat transition">
                <span>← Kembali ke Beranda</span>
            </a>

            <div class="mt-6" data-reveal>
                <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                    {{ $story['category'] }}
                </span>

                <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold leading-tight text-erles-dark">
                    {{ $story['title'] }}
                </h1>

                <div class="mt-4 pb-5 border-b border-erles-dark/12 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs font-semibold text-erles-muted">
                    <span class="text-erles-dark font-extrabold">{{ $story['author'] }} ({{ $story['role'] }})</span>
                    <span>•</span>
                    <span>{{ $story['date'] }}</span>
                    <span>•</span>
                    <span>{{ $story['read_time'] }}</span>
                </div>
            </div>

            <div data-reveal class="mt-6 overflow-hidden rounded-3xl border-4 border-white shadow-lg aspect-16/10 bg-erles-wheat">
                <img src="{{ $story['image'] }}" alt="{{ $story['title'] }}" class="h-full w-full object-cover">
            </div>

            <p data-reveal class="mt-6 rounded-2xl border-l-4 border-erles-red bg-erles-card p-4 text-sm sm:text-base italic font-medium leading-relaxed text-erles-dark">
                {{ $story['excerpt'] }}
            </p>

            <div class="mt-6 space-y-5 text-sm sm:text-base leading-relaxed text-erles-dark/90">
                @foreach ($story['blocks'] as $block)
                    @if ($block['type'] === 'heading')
                        <h2 class="pt-3 text-xl sm:text-2xl font-extrabold text-erles-dark">
                            {{ $block['text'] }}
                        </h2>
                    @elseif ($block['type'] === 'tip')
                        <div class="rounded-2xl border border-erles-dark/15 bg-erles-soft-yellow p-5">
                            <strong class="block text-xs sm:text-sm font-extrabold uppercase tracking-wider text-erles-red">
                                ✨ {{ $block['title'] ?? 'Tips Dapur' }}
                            </strong>
                            <p class="mt-1.5 text-xs sm:text-sm text-erles-dark">{{ $block['text'] }}</p>
                        </div>
                    @else
                        <p>{{ $block['text'] }}</p>
                    @endif
                @endforeach
            </div>

            {{-- Author Card --}}
            <div data-reveal class="mt-10 rounded-3xl border border-erles-dark/15 bg-erles-card p-5 sm:p-6 flex items-center gap-4 shadow-xs">
                <img src="{{ asset('logo.jpg') }}" alt="{{ $site['founder'] }}" class="h-16 w-16 shrink-0 rounded-full object-cover border-2 border-erles-red">
                <div>
                    <h3 class="text-base font-extrabold text-erles-dark">{{ $site['founder'] }}</h3>
                    <p class="text-xs font-bold text-erles-red">{{ $site['founder_role'] }} • {{ $site['address_short'] }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-erles-muted">
                        Memulai panggangan rumahan setiap subuh pukul 04.00 WIB untuk menyajikan donat kentang lembut dan roti sourdough alami bagi warga Malang Raya.
                    </p>
                </div>
            </div>

            {{-- Recommended Menu --}}
            <div data-reveal class="mt-8 pt-7 border-t border-erles-dark/12">
                <h3 class="text-base font-extrabold text-erles-dark mb-4">Produk Terkait dari Dapur Kami:</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($story['recommended'] as $rec)
                        <div class="rounded-2xl border border-erles-dark/12 bg-erles-card p-4 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-erles-red">{{ $rec['tag'] }}</span>
                                <strong class="block text-sm font-extrabold text-erles-dark">{{ $rec['name'] }}</strong>
                                <span class="text-xs font-bold text-erles-muted">{{ $rec['price'] }}</span>
                            </div>
                            <a href="{{ route('profile.catalog') }}"
                               class="rounded-full bg-erles-dark px-3.5 py-2 text-xs font-extrabold text-white hover:bg-erles-red transition">
                                Katalog
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Other Stories --}}
            @if (count($otherStories) > 0)
                <div data-reveal class="mt-10 pt-7 border-t border-erles-dark/12">
                    <h3 class="text-base font-extrabold text-erles-dark mb-4">Baca Catatan Dapur Lainnya:</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($otherStories as $other)
                            <a href="{{ route('profile.story', $other['slug']) }}"
                               class="group rounded-2xl border border-erles-dark/12 bg-erles-card p-4 hover:border-erles-red transition">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-erles-red">{{ $other['category'] }}</span>
                                <strong class="mt-1 block text-sm font-extrabold text-erles-dark group-hover:text-erles-red transition">
                                    {{ $other['title'] }}
                                </strong>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
</x-layouts.app>
