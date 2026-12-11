@props([
    'title' => 'Erles Bakery Malang – Profil Dapur Roti & Donat Kentang Artisan',
    'description' => 'Web Profile resmi Erles Bakery oleh Bu Erni Lestari di Lowokwaru, Kota Malang (@erles_donut.mlg). Roti manis lembut, donat kentang kukus lokal, sourdough fermentasi 24 jam, dan hampers.',
    'site' => [],
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FFF0E0">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Mouse+Memoirs&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-erles-bg text-erles-dark selection:bg-erles-yellow selection:text-erles-dark webview-page-bottom">

    {{-- Top Floating Pill Navigation --}}
    <header class="sticky top-3 z-40 px-3 sm:px-5 pt-2 mb-3 sm:mb-5">
        <div class="mx-auto max-w-6xl flex justify-center">
            <nav aria-label="Navigasi Utama" class="w-full md:w-fit flex items-center justify-between md:justify-center gap-3 md:gap-7 rounded-full border border-erles-dark/15 bg-erles-bg/92 backdrop-blur-md px-4 sm:px-6 py-2 shadow-[0_10px_28px_-6px_rgba(74,46,23,0.14)]">

                {{-- Desktop Left Links --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('profile.home') }}"
                       class="text-xs font-extrabold tracking-widest uppercase transition-colors {{ request()->routeIs('profile.home') ? 'text-erles-red' : 'text-erles-dark hover:text-erles-red' }}">
                        BERANDA
                    </a>
                    <a href="{{ route('profile.about') }}"
                       class="text-xs font-extrabold tracking-widest uppercase transition-colors {{ request()->routeIs('profile.about') ? 'text-erles-red' : 'text-erles-dark hover:text-erles-red' }}">
                        TENTANG
                    </a>
                </div>

                {{-- Center Brand Logo --}}
                <a href="{{ route('profile.home') }}" class="flex items-center gap-2.5 md:px-3 group" aria-label="Erles Bakery Beranda">
                    <img src="{{ asset('logo.jpg') }}"
                         alt="Logo Erles Bakery"
                         class="h-9 w-9 sm:h-10 sm:w-10 shrink-0 rounded-full object-cover border-2 border-[#F3CA3E] shadow-sm transition-transform duration-200 group-hover:-rotate-6 group-hover:scale-105">
                    <div class="flex flex-col">
                        <span class="font-brand text-2xl sm:text-[30px] leading-none tracking-tight text-erles-dark transition-colors group-hover:text-erles-red">
                            {{ $site['short_name'] ?? 'erles' }}
                        </span>
                        <span class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-erles-muted md:hidden">
                            Bakery Malang
                        </span>
                    </div>
                </a>

                {{-- Desktop Right Links --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('profile.catalog') }}"
                       class="text-xs font-extrabold tracking-widest uppercase transition-colors {{ request()->routeIs('profile.catalog') ? 'text-erles-red' : 'text-erles-dark hover:text-erles-red' }}">
                        KATALOG
                    </a>
                    <a href="{{ route('profile.contact') }}"
                       class="inline-flex items-center gap-1.5 rounded-full bg-erles-dark px-4 py-2 text-xs font-extrabold tracking-wider uppercase text-white transition-all hover:bg-erles-red">
                        <span>KONTAK</span>
                    </a>
                </div>

                {{-- Mobile Live Badge + Drawer Button --}}
                <div class="flex md:hidden items-center gap-2">
                    <a href="{{ $site['whatsapp_url'] ?? 'https://wa.me/6282145346270' }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-full bg-erles-yellow border border-erles-dark/20 px-3 py-1.5 text-[11px] font-extrabold text-erles-dark shadow-xs">
                        <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span>
                        <span>WhatsApp</span>
                    </a>
                    <button type="button"
                            data-drawer-toggle
                            aria-label="Buka menu navigasi"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-erles-dark/15 bg-erles-card text-erles-dark active:scale-95 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <line x1="4" y1="7" x2="20" y2="7"></line>
                            <line x1="4" y1="12" x2="20" y2="12"></line>
                            <line x1="4" y1="17" x2="20" y2="17"></line>
                        </svg>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    {{-- Mobile Slide-Over Drawer --}}
    <div data-drawer-overlay class="fixed inset-0 z-50 hidden justify-end bg-erles-dark/50 backdrop-blur-xs">
        <div class="w-[84%] max-w-xs h-full bg-erles-bg p-6 flex flex-col justify-between shadow-2xl border-l border-erles-dark/15">
            <div>
                <div class="flex items-center justify-between pb-5 border-b border-erles-dark/15">
                    <a href="{{ route('profile.home') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('logo.jpg') }}" alt="Erles Bakery" class="h-10 w-10 rounded-full object-cover border-2 border-[#F3CA3E]">
                        <div>
                            <span class="font-brand text-2xl leading-none block text-erles-dark">erles</span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-erles-muted">Web Profile Resmi</span>
                        </div>
                    </a>
                    <button type="button"
                            data-drawer-close
                            aria-label="Tutup menu"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-erles-card border border-erles-dark/15 text-erles-dark">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <div class="mt-5 flex flex-col gap-2.5">
                    <a href="{{ route('profile.home') }}"
                       class="rounded-2xl px-4 py-3 text-sm font-extrabold tracking-wide transition {{ request()->routeIs('profile.home') ? 'bg-erles-dark text-white' : 'bg-erles-card/80 text-erles-dark hover:bg-erles-wheat' }}">
                        Beranda Profil
                    </a>
                    <a href="{{ route('profile.about') }}"
                       class="rounded-2xl px-4 py-3 text-sm font-extrabold tracking-wide transition {{ request()->routeIs('profile.about') ? 'bg-erles-dark text-white' : 'bg-erles-card/80 text-erles-dark hover:bg-erles-wheat' }}">
                        Tentang & Cerita Dapur
                    </a>
                    <a href="{{ route('profile.catalog') }}"
                       class="rounded-2xl px-4 py-3 text-sm font-extrabold tracking-wide transition {{ request()->routeIs('profile.catalog') ? 'bg-erles-dark text-white' : 'bg-erles-card/80 text-erles-dark hover:bg-erles-wheat' }}">
                        Katalog Roti & Donat
                    </a>
                    <a href="{{ route('profile.contact') }}"
                       class="rounded-2xl px-4 py-3 text-sm font-extrabold tracking-wide transition {{ request()->routeIs('profile.contact') ? 'bg-erles-dark text-white' : 'bg-erles-card/80 text-erles-dark hover:bg-erles-wheat' }}">
                        Kontak & Lokasi Dapur
                    </a>
                </div>
            </div>

            <div class="pt-5 border-t border-erles-dark/15 flex flex-col gap-3">
                <div class="rounded-2xl bg-erles-card p-3.5 border border-erles-dark/10 text-xs text-erles-muted">
                    <strong class="block text-erles-dark mb-0.5">{{ $site['founder'] ?? 'Bu Erni Lestari' }}</strong>
                    <span>{{ $site['address_short'] ?? 'Lowokwaru, Kota Malang' }}</span>
                </div>
                <a href="{{ $site['whatsapp_url'] ?? 'https://wa.me/6282145346270' }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 rounded-full bg-erles-red px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-md">
                    <span>Hubungi Dapur Erles</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <main class="grow">
        {{ $slot }}
    </main>

    {{-- Compact Brand Footer --}}
    <footer class="mt-12 border-t border-erles-dark/15 bg-erles-darker text-erles-bg">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 py-10">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 pb-7 border-b border-white/10">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('logo.jpg') }}" alt="Erles Bakery" class="h-12 w-12 rounded-full object-cover border-2 border-[#F3CA3E]">
                    <div>
                        <span class="font-brand text-2xl tracking-tight text-erles-yellow block leading-none">erles bakery</span>
                        <a href="{{ $site['maps_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block text-xs text-erles-bg/80 hover:text-erles-yellow transition">
                            {{ $site['address_short'] ?? 'Jl. Ikan Gurami Gg. II No.7e, Lowokwaru, Malang' }} ↗
                        </a>
                    </div>
                </div>

                <nav aria-label="Navigasi Footer" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-bold uppercase tracking-wider text-erles-bg/85">
                    <a href="{{ route('profile.home') }}" class="hover:text-erles-yellow transition">Beranda</a>
                    <a href="{{ route('profile.about') }}" class="hover:text-erles-yellow transition">Tentang Kami</a>
                    <a href="{{ route('profile.catalog') }}" class="hover:text-erles-yellow transition">Katalog Menu</a>
                    <a href="{{ route('profile.contact') }}" class="hover:text-erles-yellow transition">Kontak & Lokasi</a>
                </nav>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ $site['instagram_url'] ?? 'https://www.instagram.com/erles_donut.mlg' }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-bold text-erles-bg hover:bg-white/20 transition">
                        <span>{{ $site['instagram_handle'] ?? '@erles_donut.mlg' }}</span>
                    </a>
                    <a href="{{ $site['whatsapp_url'] ?? 'https://wa.me/6282145346270' }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-full bg-erles-red px-4 py-2 text-xs font-extrabold text-white hover:bg-erles-yellow hover:text-erles-dark transition">
                        <span>WhatsApp Dapur</span>
                    </a>
                </div>
            </div>

            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-erles-bg/65 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} Erles Bakery Malang • Dirintis oleh {{ $site['founder'] ?? 'Bu Erni Lestari' }}.</p>
                <p>Dipanggang segar setiap subuh pukul 04.00 WIB tanpa pengawet sintetis.</p>
            </div>
        </div>
    </footer>

    {{-- Mobile Android WebView Bottom Tab Navigation --}}
    <nav aria-label="Navigasi Bawah WebView"
         class="md:hidden fixed bottom-0 inset-x-0 z-40 border-t border-erles-dark/15 bg-erles-card/95 backdrop-blur-md shadow-[0_-6px_24px_rgba(74,46,23,0.1)] webview-safe-bottom">
        <div class="grid grid-cols-4 px-2 pt-1.5">
            <a href="{{ route('profile.home') }}"
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl text-[11px] font-extrabold transition {{ request()->routeIs('profile.home') ? 'text-erles-red' : 'text-erles-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10.5 12 3l9 7.5"></path>
                    <path d="M5 9.5V20h14V9.5"></path>
                </svg>
                <span>Beranda</span>
            </a>

            <a href="{{ route('profile.about') }}"
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl text-[11px] font-extrabold transition {{ request()->routeIs('profile.about') ? 'text-erles-red' : 'text-erles-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 21s-6.5-4.35-9-8.5C1.2 9.4 3.1 5.5 6.8 5.5c2.1 0 3.7 1.2 5.2 2.9 1.5-1.7 3.1-2.9 5.2-2.9 3.7 0 5.6 3.9 3.8 7-2.5 4.15-9 8.5-9 8.5Z"></path>
                </svg>
                <span>Tentang</span>
            </a>

            <a href="{{ route('profile.catalog') }}"
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl text-[11px] font-extrabold transition {{ request()->routeIs('profile.catalog') ? 'text-erles-red' : 'text-erles-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="4" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>Katalog</span>
            </a>

            <a href="{{ route('profile.contact') }}"
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl text-[11px] font-extrabold transition {{ request()->routeIs('profile.contact') ? 'text-erles-red' : 'text-erles-muted' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0Z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <span>Kontak</span>
            </a>
        </div>
    </nav>

    {{-- Reusable Product Quick-View Modal --}}
    <x-product-modal :whatsapp-url="$site['whatsapp_url'] ?? 'https://wa.me/6282145346270'" />

</body>
</html>
