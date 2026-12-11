@props([
    'whatsappUrl' => 'https://wa.me/6282145346270',
])

<div data-product-modal
     data-wa-base="{{ $whatsappUrl }}"
     class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-erles-dark/60 backdrop-blur-xs p-0 sm:p-4">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-erles-card border border-erles-dark/15 shadow-2xl">
        <div class="relative aspect-16/10 w-full overflow-hidden bg-erles-wheat">
            <img data-modal-image src="" alt="" class="h-full w-full object-cover">
            <span data-modal-badge class="absolute top-3.5 left-3.5 rounded-full border border-erles-dark/20 bg-erles-yellow px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-erles-dark shadow-xs"></span>
            <button type="button"
                    data-modal-close
                    aria-label="Tutup detail produk"
                    class="absolute top-3.5 right-3.5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-erles-card/90 text-erles-dark shadow-md hover:bg-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span data-modal-category class="text-xs font-extrabold uppercase tracking-widest text-erles-red"></span>
                    <h3 data-modal-name class="mt-0.5 text-xl sm:text-2xl font-extrabold text-erles-dark"></h3>
                </div>
                <span data-modal-price class="shrink-0 rounded-2xl bg-erles-soft-yellow px-3.5 py-1.5 text-sm sm:text-base font-extrabold text-erles-dark border border-erles-dark/15"></span>
            </div>

            <p data-modal-desc class="mt-3 text-sm leading-relaxed text-erles-muted"></p>

            <div class="mt-4 space-y-2.5 rounded-2xl bg-erles-bg/75 p-4 border border-erles-dark/10 text-xs sm:text-[13px]">
                <div>
                    <strong class="block text-erles-dark uppercase tracking-wider text-[11px]">Komposisi Bahan Utama</strong>
                    <p data-modal-ingredients class="mt-0.5 text-erles-muted"></p>
                </div>
                <div class="pt-2 border-t border-erles-dark/10">
                    <strong class="block text-erles-dark uppercase tracking-wider text-[11px]">Jadwal Panggangan & Daya Tahan</strong>
                    <p data-modal-freshness class="mt-0.5 text-erles-muted"></p>
                </div>
            </div>

            <div class="mt-5 flex flex-col sm:flex-row gap-2.5">
                <a data-modal-wa
                   href="{{ $whatsappUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="grow inline-flex items-center justify-center gap-2 rounded-full bg-erles-dark px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-white transition hover:bg-erles-red">
                    <span>Tanya Ketersediaan via WhatsApp</span>
                </a>
                <button type="button"
                        data-modal-close
                        class="inline-flex items-center justify-center rounded-full border border-erles-dark/20 bg-erles-card px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-erles-dark hover:bg-erles-wheat">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
