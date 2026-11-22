{{-- ── Filter Sidebar (Desktop) ── --}}
<div class="space-y-6 sticky top-28">
    <div class="rounded-2xl border border-[#e5dfd8] bg-white p-5 shadow-2xs">
        {{-- Filter header + Reset --}}
        <div class="flex items-center justify-between pb-3 border-b border-[#e5dfd8]">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-[#2c2420]">Filter</h3>
                <span x-show="activeFilterCount > 0"
                      x-cloak
                      class="inline-flex items-center rounded-full bg-[#fdf3ee] border border-[#f0c9b9] px-2 py-0.5 text-[10px] font-semibold text-[#a8543b]">
                    <span x-text="activeFilterCount"></span>
                </span>
            </div>
            <button type="button"
                    @click="resetFilters(); apply();"
                    class="text-xs font-medium text-[#7a6f68] transition-colors hover:text-[#c06547] cursor-pointer">
                Reset
            </button>
        </div>

        {{-- Category checkboxes --}}
        <div class="pt-4">
            <h4 class="mb-3 text-xs font-semibold text-[#5e5449]">Categories</h4>
            <ul class="space-y-3">
                @foreach ($categories as $value => $label)
                    <li>
                        <label class="flex cursor-pointer items-center gap-2.5 text-xs text-[#2c2420] transition-colors hover:text-[#c06547]">
                            <input type="checkbox"
                                   :checked="isChecked('{{ $value }}')"
                                   @change="toggleCategory('{{ $value }}')"
                                   class="h-4 w-4 rounded border-[#d3c9c1] text-[#c06547] focus:ring-[#c06547]/30 cursor-pointer">
                            <span :class="isChecked('{{ $value }}') ? 'font-semibold text-[#c06547]' : ''">{{ $label }}</span>
                        </label>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Apply Filter button --}}
        <button type="button"
                @click="apply()"
                class="mt-6 w-full rounded-xl bg-[#c06547] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#a8543b] focus:outline-none focus:ring-2 focus:ring-[#c06547]/30 cursor-pointer shadow-xs">
            Apply filters
        </button>
    </div>

    {{-- Artisan quote badge --}}
    <p class="text-xs text-[#7a6f68] leading-relaxed px-1">
        Each piece is slightly unique. That is the beauty of handmade.
    </p>
</div>
