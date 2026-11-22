{{-- ═══════════════════════════════════════════════════════════ --}}
{{--  SEARCH BAR                                                --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="relative w-full sm:w-80">
    <label for="catalog-search-input" class="sr-only">Search catalog</label>
    <input id="catalog-search-input"
           type="text"
           name="search"
           x-ref="searchInput"
           value="{{ request('search') }}"
           placeholder="Search for a bag, pouch, or pillow.."
           class="w-full rounded-xl border border-[#d3c9c1] bg-white py-2.5 pl-10 pr-9 text-xs text-[#2c2420] shadow-2xs transition-colors placeholder:text-[#a99e96] focus:border-[#c06547] focus:outline-none focus:ring-2 focus:ring-[#c06547]/30 sm:text-sm sm:py-3 sm:pl-11 sm:pr-10">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7a6f68] sm:h-5 sm:w-5">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
    </svg>
    @if(request('search'))
        <button type="button"
                @click="clearSearch()"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-[#7a6f68] hover:text-[#c06547] transition-colors cursor-pointer"
                aria-label="Clear search">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
