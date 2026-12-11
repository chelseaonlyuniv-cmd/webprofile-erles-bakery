@props([
    'product',
])

<article
    {{ $attributes->merge([
        'class' => 'group flex flex-col overflow-hidden rounded-3xl border border-erles-dark/12 bg-erles-card shadow-[0_8px_24px_-8px_rgba(74,46,23,0.12)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_34px_-10px_rgba(74,46,23,0.2)]',
    ]) }}
    data-product-card
    data-category="{{ $product['category'] }}"
    data-search-text="{{ $product['name'] }} {{ $product['category'] }} {{ $product['description'] }} {{ $product['badge'] }}"
    data-reveal
>
    <div class="relative aspect-4/3 w-full overflow-hidden bg-erles-wheat">
        <img src="{{ $product['image'] }}"
             alt="{{ $product['name'] }}"
             loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        <span class="absolute top-3 left-3 rounded-full border border-erles-dark/20 bg-erles-yellow px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-erles-dark shadow-xs">
            {{ $product['badge'] }}
        </span>
    </div>

    <div class="flex grow flex-col justify-between p-5">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-[0.12em] text-erles-red">
                {{ $product['category'] }}
            </span>
            <h3 class="mt-1 text-lg font-extrabold leading-snug text-erles-dark">
                {{ $product['name'] }}
            </h3>
            <p class="mt-2 text-xs sm:text-[13.5px] leading-relaxed text-erles-muted line-clamp-3">
                {{ $product['description'] }}
            </p>
        </div>

        <div class="mt-4 pt-3.5 border-t border-erles-dark/10 flex items-center justify-between gap-2">
            <div>
                <span class="block text-[10px] font-bold uppercase tracking-wider text-erles-muted">Estimasi Harga</span>
                <span class="text-base font-extrabold text-erles-dark">{{ $product['price'] }}</span>
            </div>

            <button type="button"
                    data-product-trigger
                    data-product-json="{{ json_encode($product) }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-erles-wheat px-3.5 py-2 text-xs font-extrabold text-erles-dark transition hover:bg-erles-dark hover:text-white active:scale-95">
                <span>Detail Info</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </div>
</article>
