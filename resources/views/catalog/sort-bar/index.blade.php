<label class="flex items-center gap-1.5 text-xs text-[#7a6f68] sm:text-sm">
    <span class="whitespace-nowrap hidden sm:inline">Sort by</span>
    <select name="sort"
            onchange="this.form.submit()"
            class="rounded-xl border border-[#d3c9c1] bg-white px-2.5 py-2 text-xs font-medium text-[#2c2420] shadow-2xs focus:border-[#c06547] focus:outline-none focus:ring-2 focus:ring-[#c06547]/30 sm:text-sm sm:px-3 cursor-pointer">
        @foreach ($sortOptions as $value => $label)
            <option value="{{ $value }}" @selected(request('sort', 'newest') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</label>
