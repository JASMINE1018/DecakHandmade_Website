@extends('layouts.catalog')

@section('title', 'Catalog')

@section('content')

    <div x-data="catalogFilterComponent({
            selectedCategories: @json($selectedCategories),
            categoryLabels: @json($categories),
            catalogUrl: '{{ route('catalog.index') }}'
         })"
         @keydown.escape.window="mobileFilterOpen = false"
         class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{--  BREADCRUMB & HEADER                                        --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <nav class="mb-3 text-xs text-[#7a6f68]">
            <ol class="flex items-center gap-1.5">
                <li>
                    <a href="{{ route('home') }}" class="transition-colors hover:text-[#c06547]">Home</a>
                </li>
                <li class="text-[#d3c9c1]">/</li>
                <li class="font-medium text-[#2c2420]">Catalog</li>
            </ol>
        </nav>

        <div class="mb-6 sm:mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-[#2c2420] sm:text-4xl">
                Crafts for everyday life
            </h1>
            <p class="mt-2 text-sm text-[#7a6f68]">
                Slowly crafted, chosen to accompany you longer.
            </p>
        </div>

        <form id="catalogFilterForm"
              x-ref="filterForm"
              action="{{ route('catalog.index') }}"
              method="GET">

            {{-- Hidden inputs container synced with active categories --}}
            <div id="categoryInputsContainer">
                @if(empty($selectedCategories) || in_array('all', $selectedCategories))
                    <input type="hidden" name="categories[]" value="all">
                @else
                    @foreach($selectedCategories as $cat)
                        <input type="hidden" name="categories[]" value="{{ $cat }}">
                    @endforeach
                @endif
            </div>

            {{-- Search Bar --}}
            <div class="mb-5 sm:mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                @include('catalog.search-bar.index')
            </div>

            {{-- ── Quick Horizontal Category Pills (Mobile & Tablet) ── --}}
            <div class="mb-6 -mx-4 px-4 sm:mx-0 sm:px-0 lg:hidden">
                <div class="flex items-center gap-2 overflow-x-auto pb-1.5 scrollbar-none">
                    @foreach ($categories as $value => $label)
                        <button type="button"
                                @click="quickSelect('{{ $value }}')"
                                :class="isChecked('{{ $value }}')
                                    ? 'border-[#c06547] bg-[#c06547] text-white shadow-xs'
                                    : 'border-[#e5dfd8] bg-white text-[#5e5449] hover:border-[#c06547]/50 hover:text-[#2c2420]'"
                                class="inline-flex shrink-0 items-center rounded-full border px-3.5 py-1.5 text-xs font-medium transition-all cursor-pointer">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════ --}}
            {{--  SIDEBAR FILTER + PRODUCT GRID                             --}}
            {{-- ═══════════════════════════════════════════════════════════ --}}
            <div class="flex flex-col gap-8 lg:flex-row">

                {{-- ── Filter Sidebar (Desktop only) ── --}}
                <aside class="hidden lg:block lg:w-64 shrink-0">
                    @include('catalog.filter-bar.index')
                </aside>

                {{-- ── Product Grid ── --}}
                <div class="min-w-0 flex-1">
                    @include('catalog.catalog-product._toolbar')
                    @include('catalog.catalog-product._grid')
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════ --}}
            {{--  MOBILE FILTER DRAWER (Mobile only)                         --}}
            {{-- ═══════════════════════════════════════════════════════════ --}}
            <div class="relative z-[70] lg:hidden">
                {{-- Backdrop --}}
                <div x-show="mobileFilterOpen"
                     x-cloak
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="mobileFilterOpen = false"
                     class="fixed inset-0 bg-[#2c2420]/45 backdrop-blur-[2px]">
                </div>

                {{-- Drawer Panel --}}
                <aside x-show="mobileFilterOpen"
                       x-cloak
                       x-transition:enter="transition ease-out duration-300"
                       x-transition:enter-start="translate-x-full"
                       x-transition:enter-end="translate-x-0"
                       x-transition:leave="transition ease-in duration-250"
                       x-transition:leave-start="translate-x-0"
                       x-transition:leave-end="translate-x-full"
                       class="fixed inset-y-0 right-0 flex w-full max-w-sm flex-col bg-[#faf7f2] shadow-2xl border-l border-[#e5dfd8]"
                       role="dialog"
                       aria-modal="true"
                       aria-label="Filter products">

                    {{-- Drawer Header --}}
                    <div class="flex items-center justify-between border-b border-[#e5dfd8] bg-white px-5 py-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-bold text-[#2c2420]">Filter</h3>
                                <span x-show="activeFilterCount > 0"
                                      x-cloak
                                      class="inline-flex items-center rounded-full bg-[#fdf3ee] border border-[#f0c9b9] px-2 py-0.5 text-[11px] font-semibold text-[#a8543b]">
                                    <span x-text="activeFilterCount"></span> selected
                                </span>
                            </div>
                            <p class="text-xs text-[#7a6f68] mt-0.5">Filter by category</p>
                        </div>
                        <button type="button"
                                @click="mobileFilterOpen = false"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full text-[#5e5449] transition-colors hover:bg-[#efe8df] hover:text-[#2c2420] cursor-pointer"
                                aria-label="Close filter drawer">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Drawer Content (Scrollable) --}}
                    <div class="flex-1 overflow-y-auto px-5 py-5 space-y-6">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[#7a6f68]">Categories</h4>
                                <button type="button"
                                        @click="resetFilters()"
                                        class="text-xs font-medium text-[#c06547] hover:underline cursor-pointer">
                                    Reset
                                </button>
                            </div>
                            <ul class="space-y-2.5">
                                @foreach ($categories as $value => $label)
                                    <li>
                                        <label class="flex cursor-pointer items-center justify-between rounded-xl border border-[#e5dfd8] bg-white px-4 py-3.5 transition-colors hover:border-[#c06547]/50 hover:bg-[#fdf3ee]/30"
                                               :class="isChecked('{{ $value }}') ? 'border-[#c06547] bg-[#fdf3ee]/40' : ''">
                                            <span class="text-sm font-medium"
                                                  :class="isChecked('{{ $value }}') ? 'text-[#a8543b] font-semibold' : 'text-[#2c2420]'">
                                                {{ $label }}
                                            </span>
                                            <input type="checkbox"
                                                   :checked="isChecked('{{ $value }}')"
                                                   @change="toggleCategory('{{ $value }}')"
                                                   class="h-4 w-4 rounded border-[#d3c9c1] text-[#c06547] focus:ring-[#c06547]/30 cursor-pointer">
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Artisan quote badge --}}
                        <div class="rounded-xl border border-dashed border-[#d3c9c1] bg-[#f5eee6]/40 p-3.5">
                            <p class="text-xs text-[#7a6f68] leading-relaxed italic text-center">
                                "Each piece is slightly unique. That is the beauty of handmade."
                            </p>
                        </div>
                    </div>

                    {{-- Drawer Sticky Footer --}}
                    <div class="border-t border-[#e5dfd8] bg-white p-4">
                        <div class="flex items-center gap-3">
                            <button type="button"
                                    @click="resetFilters()"
                                    class="flex-1 rounded-xl border border-[#d3c9c1] bg-white py-3 text-xs font-semibold text-[#5e5449] transition-colors hover:bg-[#faf7f2] hover:text-[#2c2420] cursor-pointer">
                                Reset
                            </button>
                            <button type="button"
                                    @click="apply()"
                                    class="flex-[2] rounded-xl bg-[#c06547] py-3 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-[#a8543b] cursor-pointer">
                                Apply filters
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    {{-- Filter State & Interaction Handler --}}
    <script>
        function catalogFilterComponent(config) {
            const categoriesMap = config.categoryLabels || {};
            let initialSelected = Array.isArray(config.selectedCategories) ? config.selectedCategories : [];

            if (initialSelected.length === 0 || initialSelected.includes('all')) {
                initialSelected = ['all'];
            }

            return {
                mobileFilterOpen: false,
                activeCategories: initialSelected,
                categoryLabels: categoriesMap,

                init() {
                    this.syncHiddenInputs();

                    this.$watch('mobileFilterOpen', (val) => {
                        if (val) {
                            document.body.classList.add('overflow-hidden');
                        } else {
                            document.body.classList.remove('overflow-hidden');
                        }
                    });
                },

                isChecked(slug) {
                    if (slug === 'all') {
                        return this.activeCategories.length === 0 || this.activeCategories.includes('all');
                    }
                    return !this.activeCategories.includes('all') && this.activeCategories.includes(slug);
                },

                get isAllSelected() {
                    return this.activeCategories.length === 0 || this.activeCategories.includes('all');
                },

                get activeFilterCount() {
                    if (this.isAllSelected) return 0;
                    return this.activeCategories.filter(c => c !== 'all').length;
                },

                get hasActiveFilters() {
                    return this.activeFilterCount > 0;
                },

                get activeNonAllCategories() {
                    if (this.isAllSelected) return [];
                    return this.activeCategories.filter(c => c !== 'all');
                },

                toggleCategory(slug) {
                    if (slug === 'all') {
                        this.activeCategories = ['all'];
                    } else {
                        let cats = this.activeCategories.filter(c => c !== 'all');

                        if (cats.includes(slug)) {
                            cats = cats.filter(c => c !== slug);
                        } else {
                            cats.push(slug);
                        }

                        if (cats.length === 0) {
                            cats = ['all'];
                        }

                        this.activeCategories = cats;
                    }

                    this.syncHiddenInputs();
                },

                quickSelect(slug) {
                    if (slug === 'all') {
                        this.activeCategories = ['all'];
                    } else {
                        this.activeCategories = [slug];
                    }
                    this.syncHiddenInputs();
                    this.$refs.filterForm.submit();
                },

                removeFilter(slug) {
                    let cats = this.activeCategories.filter(c => c !== slug && c !== 'all');
                    if (cats.length === 0) {
                        cats = ['all'];
                    }
                    this.activeCategories = cats;
                    this.syncHiddenInputs();
                    this.$refs.filterForm.submit();
                },

                resetFilters() {
                    this.activeCategories = ['all'];
                    this.syncHiddenInputs();
                },

                resetAll() {
                    window.location.href = config.catalogUrl;
                },

                clearSearch() {
                    if (this.$refs.searchInput) {
                        this.$refs.searchInput.value = '';
                    }
                    this.$refs.filterForm.submit();
                },

                apply() {
                    this.mobileFilterOpen = false;
                    this.syncHiddenInputs();
                    this.$refs.filterForm.submit();
                },

                syncHiddenInputs() {
                    const container = document.getElementById('categoryInputsContainer');
                    if (!container) return;
                    container.innerHTML = '';

                    const cats = (this.activeCategories.length === 0 || this.activeCategories.includes('all'))
                        ? ['all']
                        : this.activeCategories.filter(c => c !== 'all');

                    cats.forEach(cat => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'categories[]';
                        input.value = cat;
                        container.appendChild(input);
                    });
                }
            };
        }
    </script>

@endsection
