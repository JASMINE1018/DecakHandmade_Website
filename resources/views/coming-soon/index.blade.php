@extends('layouts.catalog')

@section('title', $pageTitle ?? 'Coming Soon')

@section('content')
    @php
        $instagramUrl = 'https://www.instagram.com/decak_handmades?utm_source=ig_web_button_share_sheet&avpt=ZDNlZDc0MzIxNw==';
    @endphp

    <section class="relative flex min-h-[76vh] items-center justify-center overflow-hidden bg-[#F9F6F1] px-4 py-20 sm:px-6">
        {{-- Soft blurred product backdrop --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <img src="{{ asset('images/home/hero-slides/mogu-bag.webp') }}"
                 alt=""
                 class="h-full w-full scale-110 object-cover opacity-35 blur-xl saturate-110">
            <div class="absolute inset-0 bg-gradient-to-b from-[#F9F6F1]/80 via-[#F9F6F1]/55 to-[#F9F6F1]/90"></div>
        </div>

        <div class="relative z-10 mx-auto flex max-w-2xl flex-col items-center text-center">
            <p class="text-xs font-medium tracking-[0.2em] text-[#6E655E]">
                {{ $pageTitle ?? 'Decak Handmade' }}
            </p>

            <h1 class="mt-3 text-5xl leading-[1.08] text-[#1F1A17] sm:text-7xl md:text-8xl"
                style="font-family: 'Pacifico', cursive;">
                Coming Soon
            </h1>

            <p class="mt-6 max-w-md text-sm leading-relaxed text-[#4A423C] sm:text-base">
                {{ $subtitle ?? "Be the first to know when it's available" }}
            </p>

            {{-- Pill CTA: Follow Instagram --}}
            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener"
               class="mt-8 flex w-full max-w-md items-center justify-between rounded-full border border-[#2B2520]/70 bg-white/75 p-1.5 pl-5 shadow-sm backdrop-blur-sm transition-colors hover:border-[#B86B4B]">
                <span class="inline-flex items-center gap-2 truncate text-left text-xs font-medium text-[#5C554F] sm:text-sm">
                    <svg class="h-4 w-4 shrink-0 text-[#2B2520]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                    </svg>
                    <span>@decak.handmade</span>
                </span>
                <span class="shrink-0 rounded-full bg-[#1F1A17] px-6 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#B86B4B] sm:text-sm">
                    Follow Instagram
                </span>
            </a>

            <a href="{{ route('catalog.index') }}"
               class="mt-6 text-xs font-medium text-[#6E655E] underline underline-offset-4 transition-colors hover:text-[#B86B4B]">
                Explore our shop in the meantime
            </a>
        </div>
    </section>
@endsection
