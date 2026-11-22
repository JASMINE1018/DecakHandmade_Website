{{-- ── Result counter + sort + mobile filter trigger ── --}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    {{-- Left: Showing X-Y of Z --}}
    <p class="text-xs text-[#7a6f68]">
        Showing <span class="font-semibold text-[#2c2420]">{{ $products->firstItem() ?? 0 }}</span>–<span class="font-semibold text-[#2c2420]">{{ $products->lastItem() ?? 0 }}</span> of <span class="font-semibold text-[#2c2420]">{{ $products->total() }}</span> products
    </p>

    {{-- Right: Filter (mobile only) + Sort --}}
    <div class="flex items-center gap-2.5">
        {{-- Mobile Filter Trigger Button --}}
        <button type="button"
                @click="mobileFilterOpen = true"
                class="inline-flex items-center gap-2 rounded-xl border border-[#d3c9c1] bg-white px-3.5 py-2 text-xs font-semibold text-[#2c2420] shadow-2xs transition-colors hover:border-[#c06547] hover:bg-[#fdf3ee] focus:outline-none focus:ring-2 focus:ring-[#c06547]/30 lg:hidden cursor-pointer"
                aria-label="Open filter menu">
            <svg class="h-4 w-4 text-[#5e5449]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
            </svg>
            <span>Filter</span>
            <span x-show="activeFilterCount > 0"
                  x-cloak
                  x-text="activeFilterCount"
                  class="inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-[#c06547] px-1 text-[10px] font-bold text-white leading-none">
            </span>
        </button>

        {{-- Sort dropdown --}}
        @include('catalog.sort-bar.index')
    </div>
</div>

{{-- ── Active Filter Badges ── --}}
<div x-show="hasActiveFilters || '{{ request('search') }}' !== ''"
     x-cloak
     class="mb-5 flex flex-wrap items-center gap-2 rounded-xl border border-[#e5dfd8] bg-white/70 px-3.5 py-2.5">
    <span class="text-xs font-semibold text-[#7a6f68]">Active:</span>

    @if (request('search'))
        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#f0c9b9] bg-[#fdf3ee] py-1 pl-2.5 pr-1.5 text-xs font-medium text-[#a8543b]">
            <span>Search: "{{ request('search') }}"</span>
            <button type="button"
                    @click="clearSearch()"
                    class="inline-flex h-4 w-4 items-center justify-center rounded-full hover:bg-[#f0c9b9] hover:text-[#5a2c20] transition-colors cursor-pointer"
                    aria-label="Remove search filter">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </span>
    @endif

    <template x-for="slug in activeNonAllCategories" :key="slug">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#f0c9b9] bg-[#fdf3ee] py-1 pl-2.5 pr-1.5 text-xs font-medium text-[#a8543b]">
            <span x-text="categoryLabels[slug] || slug"></span>
            <button type="button"
                    @click="removeFilter(slug)"
                    class="inline-flex h-4 w-4 items-center justify-center rounded-full hover:bg-[#f0c9b9] hover:text-[#5a2c20] transition-colors cursor-pointer"
                    aria-label="Remove category filter">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </span>
    </template>

    <button type="button"
            @click="resetAll()"
            class="ml-auto text-xs font-medium text-[#7a6f68] underline decoration-dotted hover:text-[#c06547] transition-colors cursor-pointer">
        Clear all
    </button>
</div>
