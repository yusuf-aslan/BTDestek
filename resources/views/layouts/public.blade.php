<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $settings->site_title)</title>
    @if($settings->site_favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $settings->site_favicon) }}">
    @endif
    <link rel="stylesheet" href="{{ asset('fonts/filament/filament/inter/index.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter Variable', ui-sans-serif, system-ui, sans-serif; }
        .clinical-shadow { shadow-[0_1px_3px_0_rgba(0,0,0,0.1),0_1px_2px_0_rgba(0,0,0,0.06)] }
        
        /* Knowledge Base Typography */
        .prose img, .lightbox-images img {
            display: block;
            max-width: 100%;
            height: auto;
            border-radius: 1rem;
            margin: 1.5rem auto;
            cursor: zoom-in;
        }
        .prose ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1.5rem; }
        .prose ol { list-style-type: decimal; margin-left: 1.5rem; margin-bottom: 1.5rem; }
        .prose h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: #1e293b; }
        .prose h3 { font-size: 1.25rem; font-weight: 700; margin-top: 1.5rem; margin-bottom: 0.75rem; color: #1e293b; }
        .prose p { margin-bottom: 1.25rem; line-height: 1.75; color: #475569; }
        
        @if($settings->is_dark_mode_enabled)
        .dark .prose h2, .dark .prose h3 { color: #f1f5f9; }
        .dark .prose p { color: #cbd5e1; }
        @endif

        /* Prevent layout shift */
        html { overflow-y: scroll; }
    </style>
    @if($settings->is_dark_mode_enabled)
    <script>
        // Set dark mode as early as possible to prevent flash
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @endif
</head>
<body class="bg-slate-50 @if($settings->is_dark_mode_enabled) dark:bg-slate-900 text-slate-900 dark:text-slate-100 selection:bg-blue-100 dark:selection:bg-blue-900 @else text-slate-900 selection:bg-blue-100 @endif min-h-screen flex flex-col transition-colors duration-300">

    <!-- Header -->
    <header class="bg-white @if($settings->is_dark_mode_enabled) dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 @else border-b border-slate-200 @endif sticky top-0 z-50 shrink-0 transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if($settings->site_logo)
                    {{-- Yazısı açık zeminde koyu, koyu zeminde beyaz olan kopyalar --}}
                    <img src="{{ asset('storage/' . \App\Support\BrandLogo::forLight($settings->site_logo)) }}" alt="{{ $settings->site_title }}" class="h-10 w-auto @if($settings->is_dark_mode_enabled) dark:hidden @endif">
                    @if($settings->is_dark_mode_enabled)
                    <img src="{{ asset('storage/' . \App\Support\BrandLogo::forDark($settings->site_logo)) }}" alt="{{ $settings->site_title }}" class="hidden h-10 w-auto dark:block">
                    @endif
                @else
                    <div class="w-10 h-10 bg-blue-700 rounded-lg flex items-center justify-center text-white shadow-lg shadow-blue-200 @if($settings->is_dark_mode_enabled) dark:shadow-blue-900/20 @endif">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg leading-tight @if($settings->is_dark_mode_enabled) dark:text-white @endif">{{ $settings->site_title }}</h1>
                        <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Bilgi İşlem Birimi</p>
                    </div>
                @endif
            </a>

            @if($settings->ip_display_position === 'header')
            <div class="hidden lg:flex px-4 py-2 bg-blue-50 dark:bg-blue-900/30 rounded-2xl border-2 border-blue-100 dark:border-blue-800/50 items-center gap-3 ml-6 shadow-sm">
                <div class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-600"></span>
                </div>
                <span class="text-xs font-black text-slate-600 dark:text-slate-300 uppercase tracking-tighter">IP ADRESİNİZ: <span class="text-blue-700 dark:text-blue-400 ml-1 text-sm antialiased">{{ request()->ip() }}</span></span>
            </div>
            @endif
            
            <div class="flex items-center gap-8">
                @php
                    // Menü adresi açık sayfayla (veya alt sayfalarıyla) eşleşiyorsa aktiftir; ana sayfa çapaları (/#submit) sayılmaz
                    $isActiveMenu = function (?string $url): bool {
                        $parts = parse_url((string) $url);
                        if ($parts === false || isset($parts['fragment']) || (isset($parts['host']) && $parts['host'] !== request()->getHost())) {
                            return false;
                        }
                        $path = trim($parts['path'] ?? '', '/');

                        return $path !== '' && (request()->is($path) || request()->is($path.'/*'));
                    };
                    $menuActive = 'text-blue-700 border-blue-700'.($settings->is_dark_mode_enabled ? ' dark:text-blue-400 dark:border-blue-400' : '');
                @endphp
                <nav class="hidden md:flex items-center gap-8 text-xs font-bold text-slate-600 @if($settings->is_dark_mode_enabled) dark:text-slate-300 @endif uppercase tracking-widest">
                    @foreach($public_menus as $menu)
                        @php $active = $isActiveMenu($menu->url) || $menu->children->contains(fn ($child) => $isActiveMenu($child->url)); @endphp
                        @if($menu->children->count() > 0)
                            <!-- Dropdown Menu -->
                            <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="flex items-center gap-1 hover:text-blue-700 @if($settings->is_dark_mode_enabled) dark:hover:text-blue-400 @endif transition py-2 border-b-2 {{ $active ? $menuActive : 'border-transparent' }} hover:border-blue-700 @if($settings->is_dark_mode_enabled) dark:hover:border-blue-400 @endif">
                                    {{ $menu->title }}
                                    <svg class="w-3 h-3 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 mt-0 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-[60]"
                                     style="display: none;">
                                    @foreach($menu->children as $child)
                                        <a href="{{ $child->url }}" target="{{ $child->target }}" @if($isActiveMenu($child->url)) aria-current="page" @endif class="block px-4 py-2 text-[11px] {{ $isActiveMenu($child->url) ? 'text-blue-700 dark:text-blue-400' : '' }} hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-blue-700 dark:hover:text-blue-400 transition-colors">
                                            {{ $child->title }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $menu->url }}" target="{{ $menu->target }}" @if($active) aria-current="page" @endif class="hover:text-blue-700 @if($settings->is_dark_mode_enabled) dark:hover:text-blue-400 @endif transition py-2 border-b-2 {{ $active ? $menuActive : 'border-transparent' }} hover:border-blue-700 @if($settings->is_dark_mode_enabled) dark:hover:border-blue-400 @endif">
                                {{ $menu->title }}
                            </a>
                        @endif
                    @endforeach
                </nav>

                @if($settings->is_dark_mode_enabled)
                <!-- Theme Toggle -->
                <button id="theme-toggle" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none transition-colors">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                </button>
                @endif
            </div>
        </div>
    </header>

    @yield('content')

    @if($settings->ip_display_position === 'fixed')
    @php
        $remoteDownload = $settings->remote_support_download_url;
        $remoteGuide = $settings->remote_support_guide_url;
    @endphp
    {{-- Dar ekranlarda sağdaki kartlar içeriğin üstüne biniyordu: altta sabit şerit olur, footer gelince onun üstünde durur --}}
    <div class="sticky bottom-0 z-[90] mt-auto min-[1880px]:hidden border-t border-slate-200 @if($settings->is_dark_mode_enabled) dark:border-slate-700 dark:bg-slate-800/95 @endif bg-white/95 backdrop-blur shadow-[0_-8px_24px_-12px_rgba(0,0,0,0.18)]">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex items-center justify-between gap-3">
            @if(filled($remoteDownload) || filled($remoteGuide))
                <div class="flex items-center gap-3 min-w-0">
                    <div class="hidden sm:flex w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5m9.25-11.396v5.714c0 .597.237 1.169.659 1.591L19 14.5M5 14.5h14m-14 0a2.5 2.5 0 00-2.5 2.5v.5A2.5 2.5 0 005 20h14a2.5 2.5 0 002.5-2.5V17a2.5 2.5 0 00-2.5-2.5"></path></svg>
                    </div>
                    <div class="hidden md:block min-w-0">
                        <span class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] leading-none mb-1">UZAK DESTEK</span>
                        <span class="block text-sm font-bold text-slate-700 dark:text-slate-200 leading-tight truncate">{{ $settings->remote_support_title ?: 'TightVNC ile bağlantı kurun' }}</span>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        @if(filled($remoteDownload))
                            <a href="{{ $remoteDownload }}" target="_blank" rel="noopener noreferrer" title="{{ $settings->remote_support_title ?: 'TightVNC ile bağlantı kurun' }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-[11px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"></path></svg>
                                <span class="md:hidden">Uzak Destek</span><span class="hidden md:inline">İndir</span>
                            </a>
                        @endif
                        @if(filled($remoteGuide))
                            <a href="{{ $remoteGuide }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 px-3 py-2 text-[11px] font-bold text-slate-700 dark:text-slate-100 transition hover:bg-slate-100 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"></path></svg>
                                Kurulum
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="ml-auto flex items-center gap-2.5 shrink-0">
                <div class="hidden sm:flex w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-900/30 items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex flex-col items-end sm:items-start">
                    <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.15em] sm:tracking-[0.2em] leading-none mb-1"><span class="hidden sm:inline">CİHAZ </span>IP ADRESİNİZ</span>
                    <span class="text-base sm:text-lg font-black text-blue-700 dark:text-blue-400 leading-none tracking-tight select-all">{{ request()->ip() }}</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Footer -->
    <footer class="{{ $settings->ip_display_position === 'fixed' ? 'min-[1880px]:mt-auto' : 'mt-auto' }} py-10 border-t border-slate-200 @if($settings->is_dark_mode_enabled) dark:border-slate-700 bg-white dark:bg-slate-800 @else bg-white @endif shrink-0 transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-400 @if($settings->is_dark_mode_enabled) dark:text-slate-500 @endif text-xs font-medium uppercase tracking-widest">&copy; {{ date('Y') }} Hastane Bilgi İşlem Birimi <span class="ml-2 opacity-50">v1.35</span></p>
            
            @if($settings->ip_display_position === 'footer')
            <div class="px-4 py-2 bg-slate-100 @if($settings->is_dark_mode_enabled) dark:bg-slate-700 rounded-full border border-slate-200 dark:border-slate-600 @else rounded-full border border-slate-200 @endif flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span class="text-xs font-bold text-slate-600 @if($settings->is_dark_mode_enabled) dark:text-slate-300 @endif tracking-wider">IP Adresiniz: <span class="text-blue-700 @if($settings->is_dark_mode_enabled) dark:text-blue-400 @endif">{{ request()->ip() }}</span></span>
            </div>
            @endif

            <div class="flex gap-6 text-xs font-bold text-slate-400 uppercase tracking-widest">
                <a href="/admin" class="hover:text-blue-600 @if($settings->is_dark_mode_enabled) dark:hover:text-blue-400 @endif">Teknisyen Girişi</a>
            </div>
        </div>
    </footer>

    <!-- Image Lightbox Modal -->
    <div x-data="{ open: false, src: '' }" 
         @keydown.escape.window="open = false" 
         @open-lightbox.window="open = true; src = $event.detail"
         x-show="open" 
         class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div @click.outside="open = false" class="relative max-w-7xl max-h-[90vh] w-full flex items-center justify-center">
            <img :src="src" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl object-contain">
            <button @click="open = false" class="absolute -top-12 right-0 text-white hover:text-slate-300 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

    <script>
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        const themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {
            // toggle icons inside button
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // if set via local storage previously
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }

            // if NOT set via local storage previously
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Metin editöründen gelen görselleri sayfadan ayrılmadan büyütür.
            const articleImages = document.querySelectorAll('.prose img, .lightbox-images img');
            
            articleImages.forEach(img => {
                // Add styling to indicate clickability
                img.classList.add('hover:opacity-90', 'transition', 'duration-300');
                
                // Add click event
                img.addEventListener('click', (e) => {
                    e.preventDefault();
                    window.dispatchEvent(new CustomEvent('open-lightbox', { 
                        detail: img.src 
                    }));
                });
            });
        });
    </script>

    @if($settings->ip_display_position === 'fixed')
    @php
        // Ana sayfa dışında kartlar içeriği kapatmasın diye simgeye küçülür, tıklayınca açılır
        $floatingCollapsible = ! request()->routeIs('home');
    @endphp
    <div class="fixed bottom-4 right-4 z-[100] hidden min-[1880px]:flex flex-col items-end gap-2.5 sm:bottom-10 sm:right-10"
        @if($floatingCollapsible) x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" @endif>
        <div id="floating-support-cards" class="flex w-[min(19rem,calc(100vw-2rem))] flex-col gap-2.5"
            @if($floatingCollapsible) x-show="open" x-transition.origin.bottom.right style="display: none" @endif>
        @if(filled($settings->remote_support_download_url) || filled($settings->remote_support_guide_url))
            <div class="px-4 py-3.5 bg-white dark:bg-slate-800 rounded-2xl border-2 border-slate-200 dark:border-slate-700 shadow-[0_20px_45px_-15px_rgba(0,0,0,0.3)] border-l-[10px] border-l-emerald-500">
                <div class="flex items-center gap-2.5 mb-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5m9.25-11.396v5.714c0 .597.237 1.169.659 1.591L19 14.5M5 14.5h14m-14 0a2.5 2.5 0 00-2.5 2.5v.5A2.5 2.5 0 005 20h14a2.5 2.5 0 002.5-2.5V17a2.5 2.5 0 00-2.5-2.5"></path></svg>
                    </div>
                    <div>
                        <span class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] leading-none mb-1">UZAK DESTEK</span>
                        <span class="block text-sm font-bold text-slate-700 dark:text-slate-200 leading-tight">{{ $settings->remote_support_title ?: 'TightVNC ile bağlantı kurun' }}</span>
                    </div>
                </div>

                <div class="grid gap-2 {{ filled($settings->remote_support_download_url) && filled($settings->remote_support_guide_url) ? 'grid-cols-2' : 'grid-cols-1' }}">
                    @if(filled($settings->remote_support_download_url))
                        <a href="{{ $settings->remote_support_download_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-emerald-600 px-2.5 py-2 text-[11px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"></path></svg>
                            İndir
                        </a>
                    @endif
                    @if(filled($settings->remote_support_guide_url))
                        <a href="{{ $settings->remote_support_guide_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 px-2.5 py-2 text-[11px] font-bold text-slate-700 dark:text-slate-100 transition hover:bg-slate-100 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"></path></svg>
                            Kurulum
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <div class="px-4 py-3.5 bg-white dark:bg-slate-800 rounded-2xl border-2 border-slate-200 dark:border-slate-700 shadow-[0_20px_45px_-12px_rgba(0,0,0,0.25)] flex items-center gap-3 transition-all hover:scale-[1.02] group border-l-[10px] border-l-blue-600">
            <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex flex-col">
                <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] leading-none mb-1">CİHAZ IP ADRESİNİZ</span>
                <span class="text-xl font-black text-blue-700 dark:text-blue-400 leading-none tracking-tight">{{ request()->ip() }}</span>
            </div>
        </div>
        </div>

        @if($floatingCollapsible)
            <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="floating-support-cards"
                :title="open ? 'Kapat' : 'Uzak destek ve IP adresi'"
                class="w-12 h-12 rounded-full bg-blue-600 text-white shadow-[0_15px_35px_-10px_rgba(37,99,235,0.7)] flex items-center justify-center transition hover:bg-blue-700 hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                <span class="sr-only">Uzak destek ve IP adresi</span>
                <svg x-show="! open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <svg x-show="open" style="display: none" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        @endif
    </div>
    @endif

    @include('public.ticket-updates')
</body>
</html>
