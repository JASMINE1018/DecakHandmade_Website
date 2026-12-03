<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Catalog') — {{ config('app.name', 'Decak Handmade') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Untitled46_20261017121445.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Pacifico&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{--  NAVBAR                                                    --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 border-b border-[#E5E0D8] bg-[#F9F6F1]/95 backdrop-blur-md">
        <div class="mx-auto grid h-20 max-w-7xl grid-cols-[1fr_auto] items-center gap-4 px-4 sm:px-6 md:grid-cols-[1fr_auto_1fr] md:px-10 lg:px-16">

            {{-- ── Left: Logo ── --}}
            <a href="{{ route('home') }}" aria-label="Decak Handmade — Home" class="flex w-fit items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B]">
                <img src="{{ asset('images/Untitled46_20261017121445.png') }}" alt="Decak Handmade Logo" class="h-12 w-auto object-contain">
            </a>

            {{-- ── Centre: Nav links (desktop) ── --}}
            <nav aria-label="Main navigation" class="hidden md:block md:justify-self-center">
                <ul class="flex items-center gap-7 lg:gap-9">
                    <li>
                        <a href="{{ route('home') }}"
                           class="inline-block border-b pb-1 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B] {{ request()->routeIs('home') ? 'border-[#B86B4B] text-[#B86B4B]' : 'border-transparent text-[#2B2520] hover:text-[#B86B4B]' }}">
                            HOME
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index') }}"
                           class="inline-block border-b pb-1 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B] {{ request()->routeIs('catalog.*') ? 'border-[#B86B4B] text-[#B86B4B]' : 'border-transparent text-[#2B2520] hover:text-[#B86B4B]' }}">
                            CATALOG
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('story.index') }}"
                           class="inline-block border-b pb-1 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B] {{ request()->routeIs('story.*') ? 'border-[#B86B4B] text-[#B86B4B]' : 'border-transparent text-[#2B2520] hover:text-[#B86B4B]' }}">
                            OUR STORY
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- ── Right: Action icons ── --}}
            <div class="flex items-center justify-self-end gap-3 sm:gap-4 md:gap-5">
                {{-- Search pill form --}}
                <div class="hidden w-28 md:block lg:w-36 xl:w-44">
                    <form action="{{ route('catalog.index') }}" method="GET" role="search" class="w-full">
                        <label for="catalog-nav-search" class="sr-only">Search products</label>
                        <div class="flex items-center rounded-full border border-[#D6CFC5] bg-transparent px-3.5 py-1.5 text-xs transition-colors focus-within:border-[#B86B4B]">
                            <input
                                id="catalog-nav-search"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search products..."
                                class="min-w-0 flex-1 appearance-none border-0 bg-transparent p-0 font-[inherit] text-xs text-[#5C554F] shadow-none placeholder:text-[#8C837A] focus:border-0 focus:outline-none focus:ring-0"
                            />
                            <button type="submit" aria-label="Search" class="ml-2 inline-flex text-[#8C837A] transition-colors hover:text-[#B86B4B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#B86B4B]">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-3.5 w-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- User account icon --}}
                <a href="{{ route('user.dashboard') }}" aria-label="My account" class="inline-flex text-[#2B2520] transition-colors hover:text-[#B86B4B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B] p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-[18px] w-[18px]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </a>

                {{-- Shopping cart drawer trigger --}}
                <button type="button" @click="$dispatch('open-cart-drawer')" aria-label="Shopping cart" class="relative inline-flex text-[#2B2520] transition-colors hover:text-[#B86B4B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B] p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-[18px] w-[18px]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span data-cart-badge class="hidden absolute -right-1.5 -top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#B86B4B] px-1 text-[9px] font-bold text-white">0</span>
                </button>

                {{-- Mobile menu button --}}
                <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" aria-label="Toggle menu" class="inline-flex text-[#2B2520] transition-colors hover:text-[#B86B4B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#B86B4B] md:hidden p-1">
                    <svg x-show="!mobileOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- ── Mobile menu panel ── --}}
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="border-t border-[#E5E0D8] bg-[#F9F6F1] px-6 py-6 md:hidden">
            <nav aria-label="Mobile navigation">
                <ul class="flex flex-col">
                    <li>
                        <a href="{{ route('home') }}" @click="mobileOpen = false"
                           class="flex items-center justify-between border-b border-[#E5E0D8] py-3.5 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors {{ request()->routeIs('home') ? 'text-[#B86B4B]' : 'text-[#2B2520]' }}">
                            <span>HOME</span>
                            @if(request()->routeIs('home'))
                                <span aria-hidden="true" class="h-px w-6 bg-[#B86B4B]"></span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index') }}" @click="mobileOpen = false"
                           class="flex items-center justify-between border-b border-[#E5E0D8] py-3.5 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors {{ request()->routeIs('catalog.*') ? 'text-[#B86B4B]' : 'text-[#2B2520]' }}">
                            <span>CATALOG</span>
                            @if(request()->routeIs('catalog.*'))
                                <span aria-hidden="true" class="h-px w-6 bg-[#B86B4B]"></span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('story.index') }}" @click="mobileOpen = false"
                           class="flex items-center justify-between border-b border-[#E5E0D8] py-3.5 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors {{ request()->routeIs('story.*') ? 'text-[#B86B4B]' : 'text-[#2B2520]' }}">
                            <span>OUR STORY</span>
                            @if(request()->routeIs('story.*'))
                                <span aria-hidden="true" class="h-px w-6 bg-[#B86B4B]"></span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.dashboard') }}" @click="mobileOpen = false"
                           class="flex items-center justify-between border-b border-[#E5E0D8] py-3.5 text-[11px] font-medium uppercase tracking-[0.18em] transition-colors {{ request()->routeIs('user.*') ? 'text-[#B86B4B]' : 'text-[#2B2520]' }}">
                            <span>MY ACCOUNT</span>
                            @if(request()->routeIs('user.*'))
                                <span aria-hidden="true" class="h-px w-6 bg-[#B86B4B]"></span>
                            @endif
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="mt-5">
                <form action="{{ route('catalog.index') }}" method="GET" role="search" class="w-full">
                    <label for="catalog-nav-search-mobile" class="sr-only">Search products</label>
                    <div class="flex items-center rounded-full border border-[#D6CFC5] bg-transparent px-4 py-1.5 text-xs transition-colors focus-within:border-[#B86B4B]">
                        <input
                            id="catalog-nav-search-mobile"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search products..."
                            class="min-w-0 flex-1 appearance-none border-0 bg-transparent p-0 font-[inherit] text-xs text-[#5C554F] shadow-none placeholder:text-[#8C837A] focus:border-0 focus:outline-none focus:ring-0"
                        />
                        <button type="submit" aria-label="Search" class="ml-2 inline-flex text-[#8C837A] transition-colors hover:text-[#B86B4B]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </header>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{--  MAIN CONTENT                                              --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <main>
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{--  FOOTER                                                    --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    @php
        $footerWhatsapp = $whatsappUrl ?? null;

        if (! $footerWhatsapp) {
            $footerPhone = preg_replace('/\D+/', '', (string) \App\Models\Setting::get('store_phone', '0812-3456-7890')) ?? '';

            if (str_starts_with($footerPhone, '0')) {
                $footerPhone = '62'.substr($footerPhone, 1);
            } elseif (str_starts_with($footerPhone, '8')) {
                $footerPhone = '62'.$footerPhone;
            }

            $footerWhatsapp = 'https://wa.me/'.($footerPhone !== '' ? $footerPhone : '6281234567890');
        }
    @endphp

        <footer class="bg-[#2A231E] px-8 pb-10 pt-16 text-[#D8D2CB] md:px-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid grid-cols-1 gap-10 border-b border-[#3D342D] pb-14 md:grid-cols-12">
                {{-- Brand --}}
                <div class="md:col-span-5">
                    <h2 class="mb-3 text-xl font-bold text-white tracking-tight" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                        Decak Handmade
                    </h2>
                    <p class="max-w-xs text-xs leading-relaxed text-[#A89F96]">
                        Handmade pieces with a personal touch for every special story.
                    </p>
                </div>

                {{-- Navigation --}}
                <nav aria-label="Footer navigation" class="md:col-span-2">
                    <h3 class="mb-4 text-xs font-semibold tracking-wider text-white">Navigation</h3>
                    <ul class="space-y-3 text-xs">
                        <li>
                            <a href="{{ route('home') }}" class="text-[#A89F96] transition-colors hover:text-white">
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index') }}" class="text-[#A89F96] transition-colors hover:text-white">
                                Catalog
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('story.index') }}" class="text-[#A89F96] transition-colors hover:text-white">
                                Our Story
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#testimonial" class="text-[#A89F96] transition-colors hover:text-white">
                                Testimonials
                            </a>
                        </li>
                    </ul>
                </nav>

                {{-- Help --}}
                <nav aria-label="Help" class="md:col-span-2">
                    <h3 class="mb-4 text-xs font-semibold tracking-wider text-white">Help</h3>
                    <ul class="space-y-3 text-xs">
                        <li>
                            <a href="#faq" class="text-[#A89F96] transition-colors hover:text-white">
                                FAQ
                            </a>
                        </li>
                        <li>
                            <a href="#how-to-order" class="text-[#A89F96] transition-colors hover:text-white">
                                How to Order
                            </a>
                        </li>
                        <li>
                            <a href="#returns" class="text-[#A89F96] transition-colors hover:text-white">
                                Returns
                            </a>
                        </li>
                    </ul>
                </nav>

                {{-- Contact Us --}}
                <div class="md:col-span-3">
                    <h3 class="mb-4 text-xs font-semibold tracking-wider text-white">Contact Us</h3>
                    <ul class="space-y-3 text-xs text-[#A89F96]">
                        <li>
                            <a href="https://www.instagram.com/decak_handmades?utm_source=ig_web_button_share_sheet&avpt=ZDNlZDc0MzIxNw==" target="_blank" rel="noreferrer" class="transition-colors hover:text-white">
                                @decak.handmade
                            </a>
                        </li>
                        <li>
                            <a href="{{ $footerWhatsapp }}" target="_blank" rel="noreferrer" class="transition-colors hover:text-white">
                                WhatsApp customer service
                            </a>
                        </li>
                        <li>WhatsApp number coming soon</li>
                    </ul>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="flex flex-col items-center justify-between gap-4 pt-8 text-[11px] text-[#8C837A] sm:flex-row">
                <p>&copy; {{ date('Y') }} Decak Handmade. All rights reserved.</p>

                <div class="flex items-center gap-2.5">
                    <a href="https://www.instagram.com/decak_handmades?utm_source=ig_web_button_share_sheet&avpt=ZDNlZDc0MzIxNw==" target="_blank" rel="noreferrer" aria-label="Instagram Decak Handmade"
                       class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-[#2A231E] transition-colors hover:bg-[#E5E0D8]">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <x-cart-drawer />

    @stack('floating')
    @stack('scripts')

</body>
</html>

