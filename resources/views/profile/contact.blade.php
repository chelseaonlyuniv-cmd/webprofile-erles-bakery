<x-layouts.app
    title="Kontak & Lokasi Dapur – Erles Bakery Malang"
    :site="$site"
>
    {{-- 1. HERO CONTACT --}}
    <section class="pt-4 pb-8 sm:pt-8 sm:pb-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-8 text-center" data-reveal>
            <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark shadow-xs">
                Kontak & Layanan
            </span>
            <h1 class="mt-3 font-display text-5xl sm:text-7xl leading-[0.95] text-erles-dark">
                Let’s Connect With Our Bakery
            </h1>
            <p class="mt-3 mx-auto max-w-2xl text-sm sm:text-base leading-relaxed text-erles-muted">
                Ingin bertanya ketersediaan roti hangat hari ini, konsultasi hampers acara spesial, atau berkunjung langsung ke dapur kami di Lowokwaru, Kota Malang? Kami siap menyambut Anda.
            </p>

            <div class="mt-5 flex justify-center">
                <div data-kitchen-status class="inline-flex items-center gap-2 rounded-full border border-erles-dark/15 bg-erles-card px-4 py-2 text-xs font-extrabold text-erles-dark shadow-xs">
                    <span data-status-dot class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span data-status-label>{{ $site['hours'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. FOUR TOUCHPOINT CARDS --}}
    <section class="py-4 sm:py-6">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                {{-- WhatsApp --}}
                <div data-reveal class="rounded-3xl border border-erles-dark/12 bg-erles-card p-5 flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 text-lg font-bold">💬</span>
                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">Respons Cepat</span>
                        </div>
                        <h2 class="mt-4 text-base font-extrabold text-erles-dark">WhatsApp Dapur</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-erles-muted">
                            Konsultasi langsung dengan tim dapur Bu Erni untuk info stok roti segar & hampers.
                        </p>
                        <strong class="mt-3 block text-sm font-extrabold text-erles-dark">{{ $site['phone'] }}</strong>
                    </div>
                    <a href="{{ $site['whatsapp_url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center justify-center rounded-full bg-emerald-600 px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-emerald-700 transition">
                        Chat WhatsApp
                    </a>
                </div>

                {{-- Instagram --}}
                <div data-reveal class="rounded-3xl border border-erles-dark/12 bg-erles-card p-5 flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-100 text-rose-700 text-lg font-bold">📸</span>
                            <span class="rounded-full bg-rose-100 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-rose-800">Update Harian</span>
                        </div>
                        <h2 class="mt-4 text-base font-extrabold text-erles-dark">Instagram Resmi</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-erles-muted">
                            Ikuti story panggangan subuh, inspirasi kemasan hampers, dan menu musiman terbaru.
                        </p>
                        <strong class="mt-3 block text-sm font-extrabold text-erles-dark">{{ $site['instagram_handle'] }}</strong>
                    </div>
                    <a href="{{ $site['instagram_url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center justify-center rounded-full bg-erles-red px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-erles-dark transition">
                        Buka Instagram
                    </a>
                </div>

                {{-- Lokasi Dapur --}}
                <div data-reveal class="rounded-3xl border border-erles-dark/12 bg-erles-card p-5 flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-800 text-lg font-bold">📍</span>
                            <span class="rounded-full bg-erles-yellow px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-erles-dark">Dapur Fisik</span>
                        </div>
                        <h2 class="mt-4 text-base font-extrabold text-erles-dark">Lokasi Lowokwaru</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-erles-muted">
                            {{ $site['address'] }}
                        </p>
                    </div>
                    <a href="{{ $site['maps_url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center justify-center rounded-full bg-erles-dark px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-erles-red transition">
                        Petunjuk Maps
                    </a>
                </div>

                {{-- Email & Acara --}}
                <div data-reveal class="rounded-3xl border border-erles-dark/12 bg-erles-card p-5 flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-erles-wheat text-erles-dark text-lg font-bold">✉️</span>
                            <span class="rounded-full bg-erles-wheat px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-erles-dark">Kemitraan</span>
                        </div>
                        <h2 class="mt-4 text-base font-extrabold text-erles-dark">Acara & Kemitraan</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-erles-muted">
                            Kebutuhan konsumsi rapat kantor, hantaran pernikahan, maupun kerjasama pasokan kafe.
                        </p>
                        <strong class="mt-3 block text-xs font-extrabold text-erles-dark break-all">{{ $site['email'] }}</strong>
                    </div>
                    <a href="mailto:{{ $site['email'] }}?subject=Informasi%20Layanan%20Erles%20Bakery"
                       class="mt-4 inline-flex items-center justify-center rounded-full border border-erles-dark/25 bg-erles-bg px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-erles-dark hover:bg-erles-dark hover:text-white transition">
                        Kirim Email
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. SPLIT SECTION: DIRECT WHATSAPP COMPOSER & GOOGLE MAPS --}}
    <section class="py-8 sm:py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">

                {{-- Client-Side Direct WhatsApp Inquiry Composer (Zero Backend) --}}
                <div data-reveal class="lg:col-span-6 rounded-[32px] border border-erles-dark/12 bg-erles-card p-6 sm:p-8 shadow-xs">
                    <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-widest text-erles-dark">
                        Pesan Cepat WhatsApp
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold text-erles-dark">Kirim Pertanyaan ke Dapur</h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-erles-muted">
                        Formulir ini langsung menyusun pesan rapi ke WhatsApp resmi Erles Bakery tanpa menyimpan data di server.
                    </p>

                    <form data-wa-form data-wa-digits="{{ $site['whatsapp_digits'] }}" class="mt-5 space-y-4">
                        <div>
                            <label for="wa-name" class="block text-xs font-extrabold uppercase tracking-wider text-erles-dark mb-1.5">
                                Nama Lengkap *
                            </label>
                            <input id="wa-name"
                                   name="name"
                                   type="text"
                                   required
                                   placeholder="Contoh: Rina Melati"
                                   class="w-full rounded-2xl border border-erles-dark/15 bg-erles-bg/60 px-4 py-3 text-sm font-medium text-erles-dark placeholder:text-erles-muted/70 focus:border-erles-red focus:outline-none">
                        </div>

                        <div>
                            <label for="wa-topic" class="block text-xs font-extrabold uppercase tracking-wider text-erles-dark mb-1.5">
                                Topik Keperluan *
                            </label>
                            <select id="wa-topic"
                                    name="topic"
                                    class="w-full rounded-2xl border border-erles-dark/15 bg-erles-bg/60 px-4 py-3 text-sm font-semibold text-erles-dark focus:border-erles-red focus:outline-none">
                                <option value="Informasi Menu & Stok Harian">🥐 Informasi Menu & Stok Harian</option>
                                <option value="Konsultasi Hampers & Hantaran">🎁 Konsultasi Hampers & Hantaran</option>
                                <option value="Konsumsi Acara / Rapat Kantor">🏢 Konsumsi Acara / Rapat Kantor</option>
                                <option value="Kunjungan Langsung ke Dapur">📍 Kunjungan Langsung ke Dapur</option>
                            </select>
                        </div>

                        <div>
                            <label for="wa-message" class="block text-xs font-extrabold uppercase tracking-wider text-erles-dark mb-1.5">
                                Isi Pertanyaan *
                            </label>
                            <textarea id="wa-message"
                                      name="message"
                                      rows="4"
                                      required
                                      placeholder="Tuliskan varian roti/donat yang ingin ditanyakan atau jadwal acara Anda..."
                                      class="w-full rounded-2xl border border-erles-dark/15 bg-erles-bg/60 px-4 py-3 text-sm font-medium text-erles-dark placeholder:text-erles-muted/70 focus:border-erles-red focus:outline-none"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-erles-dark px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-md transition hover:bg-erles-red active:scale-[0.99]">
                            <span>Teruskan Pesan ke WhatsApp Resmi</span>
                        </button>
                    </form>
                </div>

                {{-- Embedded Google Maps & Operational Details --}}
                <div data-reveal class="lg:col-span-6 rounded-[32px] border border-erles-dark/12 bg-erles-card p-6 sm:p-8 shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-widest text-erles-dark">
                            Peta Lokasi
                        </span>
                        <h2 class="mt-3 text-2xl font-extrabold text-erles-dark">Dapur & Toko Fisik Malang</h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-erles-muted">
                            {{ $site['address'] }}
                        </p>

                        <div class="mt-4 overflow-hidden rounded-2xl border border-erles-dark/15 bg-erles-wheat">
                            <iframe
                                title="Peta Lokasi Erles Bakery Malang"
                                src="{{ $site['maps_embed_url'] }}"
                                width="100%"
                                height="250"
                                style="border: 0"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3 text-xs sm:text-[13px]">
                        <div class="rounded-2xl bg-erles-bg/75 p-3.5 border border-erles-dark/10">
                            <strong class="block text-erles-dark">⏰ Jam Operasional</strong>
                            <span class="text-erles-muted">{{ $site['hours'] }} • {{ $site['fresh_note'] }}</span>
                        </div>
                        <div class="rounded-2xl bg-erles-bg/75 p-3.5 border border-erles-dark/10">
                            <strong class="block text-erles-dark">🛵 Layanan Pengiriman & Kunjungan</strong>
                            <span class="text-erles-muted">Melayani ambil langsung di dapur Lowokwaru maupun pengiriman kurir instan area Malang Raya.</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 4. FAQ SECTION --}}
    <section class="py-8 sm:py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-8">
            <div data-reveal class="text-center mb-7">
                <span class="inline-block rounded-full border border-erles-dark/20 bg-erles-yellow px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-erles-dark">
                    Informasi Layanan
                </span>
                <h2 class="mt-3 font-display text-4xl sm:text-5xl text-erles-dark">
                    Pertanyaan Umum Pengunjung
                </h2>
            </div>

            <div data-faq-list class="space-y-3">
                @foreach ($faqs as $faq)
                    <div data-faq-item data-reveal class="overflow-hidden rounded-2xl border border-erles-dark/15 bg-erles-card">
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
</x-layouts.app>
