@extends('layouts.catalog')

@section('title', 'Sustainability')

@section('content')
    @php
        $secondLifeSlides = [
            [
                'title' => 'Patchwork Pouch',
                'material' => 'Leftover batik & lurik scraps',
                'caption' => 'Everyday zip pouches pieced from studio offcuts.',
                'ratio' => 'Photo Placeholder — Patchwork Pouch',
            ],
            [
                'title' => 'Patchwork Cushion',
                'material' => 'Outdoor furniture textile offcuts',
                'caption' => 'Turned from a single sack of leftover upholstery fabric.',
                'ratio' => 'Photo Placeholder — Patchwork Cushion',
            ],
            [
                'title' => 'Patchwork Tote Bag',
                'material' => 'Mixed batik & woven remnants',
                'caption' => 'Durable daily carryall stitched from rescued panels.',
                'ratio' => 'Photo Placeholder — Patchwork Tote Bag',
            ],
            [
                'title' => 'Balinese Batik Prayer Mat',
                'material' => 'Curated batik fabric remnants',
                'caption' => 'Hand-pieced travel and home prayer mats made to last.',
                'ratio' => 'Photo Placeholder — Patchwork Prayer Mat',
            ],
        ];

        $studioStages = [
            [
                'step' => '01',
                'title' => 'Sorting & Selection',
                'description' => 'Leftover batik, lurik, and ecoprint pieces are sorted by fiber, weight, and motif.',
            ],
            [
                'step' => '02',
                'title' => 'Pattern & Composition',
                'description' => 'Each scrap is arranged by hand so colors and textures balance naturally.',
            ],
            [
                'step' => '03',
                'title' => 'Hand-Guided Stitching',
                'description' => 'Our Surabaya seamstresses piece and quilt every panel with steady care.',
            ],
            [
                'step' => '04',
                'title' => 'Quality Finishing',
                'description' => 'Seams, linings, and closures are inspected before leaving our studio.',
            ],
        ];

        $sdgGoals = [
            [
                'code' => 'SDGs 5',
                'label' => 'Gender Equality',
                'description' => 'Women seamstresses are partners in our production.',
                'accent' => 'border-[#C85A44]/30 bg-[#FDF3EE] text-[#9E3D2A]',
            ],
            [
                'code' => 'SDGs 8',
                'label' => 'Decent Work & Economic Growth',
                'description' => 'Craft skills become a source of work.',
                'accent' => 'border-[#8B4430]/30 bg-[#F9EFEA] text-[#703628]',
            ],
            [
                'code' => 'SDGs 12',
                'label' => 'Responsible Consumption & Production',
                'description' => 'Leftover textile becomes something useful again.',
                'accent' => 'border-[#B5813B]/35 bg-[#FBF5E8] text-[#7E561F]',
            ],
            [
                'code' => 'SDGs 17',
                'label' => 'Partnerships for the Goals',
                'description' => 'We create with companies and communities.',
                'accent' => 'border-[#5A7355]/35 bg-[#EAF0E7] text-[#3F543B]',
            ],
        ];
    @endphp

    {{-- 1. Intro Hero --}}
    <section class="border-b border-[#E5E0D8] bg-[#F9F6F1]">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-stretch lg:grid-cols-12">
            {{-- Left: Photo Placeholder --}}
            <div class="flex items-center justify-center border-b border-[#E5E0D8] bg-[#F3EBDF]/70 p-6 sm:p-10 lg:col-span-6 lg:border-b-0 lg:border-r">
                <div class="flex aspect-[4/3] w-full max-w-xl flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#C7BBAE] bg-[#FAF7F2]/80 p-8 text-center">
                    <svg class="h-10 w-10 text-[#9D8F82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="8.5" cy="10.5" r="1.5" />
                        <path d="m21 15-4.5-4.5L7 19" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-3 text-sm font-medium text-[#5C554F]">Photo Placeholder — Studio &amp; Patchwork Hands</p>
                    <p class="mt-1 text-xs text-[#8A7E73]">Foto akan ditambahkan kemudian</p>
                </div>
            </div>

            {{-- Right: Editorial Copy --}}
            <div class="flex flex-col justify-center px-6 py-14 sm:px-12 lg:col-span-6 lg:px-16 lg:py-20">
                <h1 class="font-sans text-4xl leading-[1.12] font-medium tracking-tight text-[#2B2520] sm:text-5xl">
                    Every Patch Tells a Story
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-[#5C554F]">
                    Since 2019, our studio in Surabaya has turned leftover batik, lurik, and ecoprint fabric into home décor and everyday accessories. Each piece is stitched by hand, so fabric that might have been thrown away stays in use.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#from-our-studio"
                       class="inline-flex items-center justify-center rounded-full bg-[#B86B4B] px-7 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#9E573A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B]">
                        See How It's Made
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. The Second Life Project --}}
    <section id="second-life" class="scroll-mt-24 bg-[#FAF7F2] py-16 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-sans text-3xl font-medium tracking-tight text-[#2B2520] sm:text-4xl">
                    The Second Life Project
                </h2>
                <p class="mt-3 text-base text-[#5C554F]">
                    Every Patch Tells a Story
                </p>
            </div>

            {{-- Leftover Fabric -> Made From It (Interactive Carousel) --}}
            <div x-data="{
                    active: 0,
                    slides: @js($secondLifeSlides),
                    prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length },
                    next() { this.active = (this.active + 1) % this.slides.length }
                 }"
                 class="mt-12 grid grid-cols-1 items-center gap-6 lg:grid-cols-[1fr_auto_1fr] lg:gap-8">

                {{-- Left Card: Leftover Fabric --}}
                <div class="flex flex-col rounded-2xl border border-[#E5E0D8] bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-[#2B2520]">Leftover fabric</span>
                        <span class="rounded-full bg-[#F3EBDF] px-3 py-1 text-xs font-medium text-[#703628]">Before</span>
                    </div>
                    <div class="mt-4 flex aspect-[4/3] flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#D6CFC5] bg-[#F9F6F1] p-6 text-center">
                        <svg class="h-9 w-9 text-[#9D8F82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <circle cx="8.5" cy="10.5" r="1.5" />
                            <path d="m21 15-4.5-4.5L7 19" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-3 text-sm font-medium text-[#5C554F]">Photo Placeholder — Leftover Textile Scraps</p>
                        <p class="mt-1 text-xs text-[#8A7E73]">Sisa kain batik, lurik, &amp; upholstery</p>
                    </div>
                </div>

                {{-- Center Arrow --}}
                <div class="flex items-center justify-center" aria-hidden="true">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full border border-[#D6CFC5] bg-white text-[#B86B4B] shadow-xs">
                        <svg class="h-5 w-5 rotate-90 lg:rotate-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m0 0-5-5m5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>

                {{-- Right Card: Made From It (Interactive Carousel) --}}
                <div class="flex flex-col rounded-2xl border border-[#E5E0D8] bg-white p-5 shadow-xs sm:p-6"
                     role="region"
                     aria-roledescription="carousel"
                     aria-label="Products made from leftover fabric">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#2B2520]">Made from it</span>
                        <span class="rounded-full bg-[#EAF0E7] px-3 py-1 text-xs font-medium text-[#3F543B]">After</span>
                    </div>

                    <div class="relative mt-4">
                        <div class="flex aspect-[4/3] flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#C86D51]/50 bg-[#FDF3EE]/60 p-6 text-center transition-colors">
                            <svg class="h-9 w-9 text-[#B86B4B]/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <circle cx="8.5" cy="10.5" r="1.5" />
                                <path d="m21 15-4.5-4.5L7 19" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="mt-3 text-sm font-semibold text-[#2B2520]" x-text="slides[active].ratio"></p>
                            <p class="mt-1 text-xs text-[#5C554F]" x-text="slides[active].material"></p>
                        </div>

                        {{-- Prev / Next Controls --}}
                        <div class="mt-4 flex items-center justify-between gap-3">
                            <button type="button"
                                    @click="prev()"
                                    aria-label="Previous product"
                                    class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#D6CFC5] bg-[#FAF7F2] text-[#2B2520] transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B86B4B]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>

                            <div class="min-w-0 text-center">
                                <p class="truncate text-sm font-semibold text-[#2B2520]" x-text="slides[active].title"></p>
                                <p class="truncate text-xs text-[#7A6F68]" x-text="slides[active].caption"></p>
                            </div>

                            <button type="button"
                                    @click="next()"
                                    aria-label="Next product"
                                    class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#D6CFC5] bg-[#FAF7F2] text-[#2B2520] transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B86B4B]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>

                        {{-- Slide Dots --}}
                        <div class="mt-3 flex items-center justify-center gap-2">
                            <template x-for="(slide, index) in slides" :key="index">
                                <button type="button"
                                        @click="active = index"
                                        :aria-label="'Show ' + slide.title"
                                        :aria-current="active === index ? 'true' : 'false'"
                                        :class="active === index ? 'w-6 bg-[#B86B4B]' : 'w-2 bg-[#D6CFC5] hover:bg-[#B86B4B]/50'"
                                        class="h-2 cursor-pointer rounded-full transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B86B4B]">
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Story Copy --}}
            <div class="mx-auto mt-12 max-w-3xl space-y-4 text-center text-base leading-relaxed text-[#5C554F]">
                <p>
                    A small piece of fabric still has its color, motif, and character. We rework leftover materials into new products, so they stay in use for longer.
                </p>
                <p>
                    Our scraps have become pouches, cushions, bags, and more. Swipe through the items above to see a few. In one project with an outdoor furniture company, a single sack of leftover textile became cushions, tote bags, and pouches.
                </p>
            </div>
        </div>
    </section>

    {{-- 3. From Our Studio to You --}}
    <section id="from-our-studio" class="scroll-mt-24 border-t border-[#E5E0D8] bg-[#F9F6F1] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-sans text-3xl font-medium tracking-tight text-[#2B2520] sm:text-4xl">
                    From Our Studio to You
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[#5C554F]">
                    Every stage happens by hand, with care for consistency and quality.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($studioStages as $stage)
                    <article class="flex flex-col rounded-2xl border border-[#E5E0D8] bg-white p-4 shadow-xs">
                        <div class="flex aspect-[4/3] flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#D6CFC5] bg-[#F3EBDF]/55 p-4 text-center">
                            <span class="text-xs font-semibold tracking-wider text-[#B86B4B]">Stage {{ $stage['step'] }}</span>
                            <p class="mt-1 text-xs font-medium text-[#5C554F]">Photo Placeholder</p>
                        </div>
                        <div class="mt-4 flex-1 px-1 pb-1">
                            <h3 class="text-base font-semibold text-[#2B2520]">{{ $stage['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#5C554F]">{{ $stage['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Empowering Women Through Craftsmanship --}}
    <section class="border-t border-[#E5E0D8] bg-[#F3EBDF] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 overflow-hidden rounded-3xl border border-[#E0D6C8] bg-[#FAF7F2] shadow-xs lg:grid-cols-12">
                {{-- Left: Artisan Photo Placeholder + SDG 5 Badge --}}
                <div class="relative flex min-h-[340px] flex-col items-center justify-center border-b border-[#E5E0D8] bg-[#EFE5D6] p-8 text-center lg:col-span-5 lg:border-b-0 lg:border-r">
                    <div class="flex h-full w-full flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#C7BBAE] bg-[#FAF7F2]/65 p-8">
                        <svg class="h-10 w-10 text-[#9D8F82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <circle cx="8.5" cy="10.5" r="1.5" />
                            <path d="m21 15-4.5-4.5L7 19" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-3 text-sm font-medium text-[#5C554F]">Photo Placeholder — Women Seamstresses</p>
                        <p class="mt-1 text-xs text-[#8A7E73]">Foto pengrajin perempuan di studio</p>
                    </div>
                </div>

                {{-- Right: Story & Two Patchwork Placeholders --}}
                <div class="flex flex-col justify-center p-8 sm:p-12 lg:col-span-7">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/Untitled46_20261017121445.png') }}" alt="Decak Handmade" class="h-9 w-auto object-contain">
                        <span class="text-sm font-medium text-[#7A6F68]">Every Patch Tells a Story</span>
                    </div>

                    <h2 class="mt-4 font-sans text-3xl font-medium tracking-tight text-[#2B2520] sm:text-4xl">
                        Empowering Women Through Craftsmanship
                    </h2>

                    <p class="mt-5 text-base leading-relaxed text-[#5C554F]">
                        At Decak Handmade, we believe that craftsmanship is not only about creating products. Through our handmade textile production, we create opportunities for women to contribute their skills, creativity, and craftsmanship while preserving Indonesia's rich textile heritage.
                    </p>

                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="flex aspect-[16/10] items-center justify-center rounded-xl border-2 border-dashed border-[#D6CFC5] bg-[#F3EBDF]/50 p-3 text-center">
                            <span class="text-xs font-medium text-[#7A6F68]">Photo Placeholder — Patchwork Detail 1</span>
                        </div>
                        <div class="flex aspect-[16/10] items-center justify-center rounded-xl border-2 border-dashed border-[#D6CFC5] bg-[#F3EBDF]/50 p-3 text-center">
                            <span class="text-xs font-medium text-[#7A6F68]">Photo Placeholder — Patchwork Detail 2</span>
                        </div>
                    </div>

                    <p class="mt-6 text-base leading-relaxed text-[#5C554F]">
                        By connecting traditional textile techniques with contemporary product design, Decak seeks to create meaningful value for both the people behind our products and the customers who appreciate them.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Goals We Work Toward (4 UN SDGs) --}}
    <section class="border-t border-[#E5E0D8] bg-[#FAF7F2] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-sans text-3xl font-medium tracking-tight text-[#2B2520] sm:text-4xl">
                    Goals We Work Toward
                </h2>
                <p class="mt-3 text-base leading-relaxed text-[#5C554F]">
                    Four UN Sustainable Development Goals guide how we make and who we work with.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($sdgGoals as $goal)
                    <article class="flex flex-col rounded-2xl border border-[#E5E0D8] bg-white p-6 shadow-xs">
                        <div class="flex aspect-[4/3] flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#D6CFC5] bg-[#F9F6F1] p-4 text-center">
                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $goal['accent'] }}">
                                {{ $goal['code'] }}
                            </span>
                            <p class="mt-2 text-xs font-medium text-[#7A6F68]">Icon / Photo Placeholder</p>
                        </div>
                        <h3 class="mt-5 text-base font-semibold text-[#2B2520]">
                            {{ $goal['code'] }}: {{ $goal['label'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#5C554F]">
                            {{ $goal['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Make It Last (Closing CTA) --}}
    <section class="relative overflow-hidden border-t border-[#E5E0D8] bg-[#39302A] py-20 text-white sm:py-24">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(200,109,81,0.22),transparent_55%)]"></div>

        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6">
            <p class="text-xs font-medium tracking-wide text-[#D3C9C1]">
                Background Photo Placeholder — Patchwork Cushions
            </p>
            <h2 class="mt-3 font-sans text-3xl font-medium tracking-tight text-white sm:text-5xl">
                Make It Last
            </h2>
            <p class="mt-4 text-base leading-relaxed text-[#EADCC7] sm:text-lg">
                Good care keeps a handmade piece in use for longer.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('customer-care') }}#product-care"
                   class="inline-flex items-center justify-center rounded-full bg-[#C86D51] px-7 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#A8543B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                    Read Product Care
                </a>
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center justify-center rounded-full border border-[#EADCC7]/70 bg-transparent px-7 py-3 text-sm font-semibold text-[#FAF7F2] transition-colors hover:border-white hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                    Shop the Collection
                </a>
            </div>
        </div>
    </section>
@endsection
