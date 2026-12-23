@extends('layouts.catalog')

@section('title', 'Work With Us')

@section('content')
    @php
        $rawPhone = preg_replace('/\D+/', '', (string) \App\Models\Setting::get('store_phone', '0812-3456-7890')) ?? '';

        if (str_starts_with($rawPhone, '0')) {
            $rawPhone = '62'.substr($rawPhone, 1);
        } elseif (str_starts_with($rawPhone, '8')) {
            $rawPhone = '62'.$rawPhone;
        }

        $waBaseUrl = 'https://wa.me/'.($rawPhone !== '' ? $rawPhone : '6281234567890');

        $waysToWork = [
            [
                'name' => 'Custom Products',
                'description' => 'Made to order, from a single piece to a full set. Choose the product, colors, and fabric with us.',
                'projectLabel' => 'Past Project',
                'project' => 'Made for Istiqlal Islamic Centre Toronto: patchwork prayer mats in Balinese batik.',
                'placeholder' => 'Photo Placeholder — Custom Balinese Batik Prayer Mats',
            ],
            [
                'name' => 'Corporate Gifts',
                'description' => 'Hampers, event souvenirs, and craft kits for clients, teams, and guests.',
                'projectLabel' => 'Past Project',
                'project' => 'Made for Jatim Fest 2025: event souvenirs.',
                'placeholder' => 'Photo Placeholder — Jatim Fest 2025 Corporate Souvenirs',
            ],
            [
                'name' => 'Wholesale & Bulk Orders',
                'description' => 'For retailers, concept stores, hotels, and distributors in Indonesia and abroad.',
                'projectLabel' => 'Stockist',
                'project' => 'Find us at the souvenir store in LaLisa Hotel Surabaya.',
                'placeholder' => 'Photo Placeholder — LaLisa Hotel Surabaya Display',
            ],
            [
                'name' => 'Creative Services',
                'description' => 'Patchwork workshops, sessions on sustainable textiles, and textile consultation.',
                'projectLabel' => 'Past Workshop',
                'project' => 'Held with SETC: a hands-on textile craft workshop.',
                'placeholder' => 'Photo Placeholder — SETC Textile Craft Workshop',
            ],
            [
                'name' => 'Collaboration',
                'description' => 'Brand projects, community programs, and exhibitions.',
                'projectLabel' => 'Exhibition',
                'project' => 'Shown at Uniqlo Neighborhood showcase, Tunjungan Plaza 3.',
                'placeholder' => 'Photo Placeholder — Uniqlo Neighborhood Showcase',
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

    <div x-data="{
            activeWay: 0,
            ways: @js($waysToWork),
            customerName: '',
            customerLocation: '',
            selectedCategory: 'Custom Products',
            quantity: '',
            timeline: '',
            ideaDetails: '',
            askAbout(categoryName) {
                this.selectedCategory = categoryName;
                document.getElementById('inquiry')?.scrollIntoView({ behavior: 'smooth' });
            },
            buildWhatsAppUrl() {
                const name = this.customerName.trim() || '[name or company]';
                const location = this.customerLocation.trim() || '[city, country]';
                const category = this.selectedCategory || 'Custom Products';
                const qty = this.quantity.trim() || '[how many?]';
                const when = this.timeline.trim() || '[by when?]';
                const idea = this.ideaDetails.trim() || '[colors, fabric, occasion]';

                const message = `Hello Decak! I'm ${name} from ${location}. I'd like to ask about ${category}. I need around ${qty} by ${when}. My idea is ${idea}.`;
                return '{{ $waBaseUrl }}?text=' + encodeURIComponent(message);
            }
         }">

        {{-- 1. Hero: Let's Make Something Together --}}
        <section class="border-b border-[#E5E0D8] bg-[#F9F6F1] py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <h1 class="font-sans text-4xl leading-[1.1] font-bold tracking-tight text-[#2B2520] sm:text-5xl lg:text-6xl">
                            Let's Make Something Together
                        </h1>
                    </div>
                    <div class="flex flex-col items-start lg:col-span-5">
                        <p class="text-base leading-relaxed text-[#5C554F] sm:text-lg">
                            Custom textiles, event souvenirs, wholesale, and craft workshops, handmade in Surabaya for clients at home and abroad.
                        </p>
                        <a href="#inquiry"
                           class="mt-6 inline-flex items-center justify-center rounded-full bg-[#B86B4B] px-7 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#9E573A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B]">
                            Start an Inquiry
                        </a>
                    </div>
                </div>

                {{-- Wide Banner Photo Placeholder --}}
                <div class="mt-12 flex aspect-[16/6] min-h-[200px] w-full flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#C7BBAE] bg-[#F3EBDF]/75 p-8 text-center">
                    <svg class="h-10 w-10 text-[#9D8F82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="8.5" cy="10.5" r="1.5" />
                        <path d="m21 15-4.5-4.5L7 19" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-3 text-sm font-medium text-[#5C554F]">Photo Placeholder — Work With Us Banner</p>
                    <p class="mt-1 text-xs text-[#8A7E73]">Foto akan ditambahkan kemudian</p>
                </div>
            </div>
        </section>

        {{-- 2. Ways to Work With Us (Interactive 5-Category Switcher) --}}
        <section class="bg-[#FAF7F2] py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <h2 class="font-sans text-3xl font-bold tracking-tight text-[#2B2520] sm:text-4xl">
                        Ways to Work With Us
                    </h2>
                    <p class="mt-3 text-base text-[#5C554F]">
                        Here are some of the projects we've done with clients and partners.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                    {{-- Left: 5 Interactive Category Tabs --}}
                    <div class="flex flex-col gap-2.5 lg:col-span-5" role="tablist" aria-label="Ways to work with Decak Handmade">
                        <template x-for="(way, index) in ways" :key="way.name">
                            <button type="button"
                                    role="tab"
                                    @click="activeWay = index"
                                    :aria-selected="activeWay === index ? 'true' : 'false'"
                                    :class="activeWay === index
                                        ? 'border-[#B86B4B] bg-[#2B2520] text-white shadow-sm'
                                        : 'border-[#E5E0D8] bg-white text-[#2B2520] hover:border-[#B86B4B]/60 hover:bg-[#FDF3EE]/50'"
                                    class="flex w-full cursor-pointer items-center justify-between rounded-2xl border px-5 py-4 text-left transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B86B4B]">
                                <span class="text-base font-semibold" x-text="way.name"></span>
                                <svg class="h-4 w-4 shrink-0 transition-transform"
                                     :class="activeWay === index ? 'translate-x-0.5 text-[#F0C9B9]' : 'text-[#9D8F82]'"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </template>
                    </div>

                    {{-- Right: Active Category Details + Photo Placeholder --}}
                    <div class="rounded-3xl border border-[#E5E0D8] bg-white p-6 shadow-xs sm:p-8 lg:col-span-7" role="tabpanel">
                        <div class="flex aspect-[16/9] w-full flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#D6CFC5] bg-[#F3EBDF]/55 p-6 text-center">
                            <svg class="h-9 w-9 text-[#9D8F82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <circle cx="8.5" cy="10.5" r="1.5" />
                                <path d="m21 15-4.5-4.5L7 19" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="mt-3 text-sm font-medium text-[#5C554F]" x-text="ways[activeWay].placeholder"></p>
                            <p class="mt-1 text-xs text-[#8A7E73]">Foto proyek akan ditambahkan kemudian</p>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-sans text-2xl font-bold text-[#2B2520]" x-text="ways[activeWay].name"></h3>
                            <p class="mt-2 text-base leading-relaxed text-[#5C554F]" x-text="ways[activeWay].description"></p>
                            <p class="mt-3 text-sm leading-relaxed text-[#5C554F]" x-text="ways[activeWay].project"></p>

                            <div class="mt-6">
                                <button type="button"
                                        @click="askAbout(ways[activeWay].name)"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-[#B86B4B] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#9E573A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B]">
                                    <span>Ask about this</span>
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M5 12h14m0 0-5-5m5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Goals We Work Toward (4 UN SDGs) --}}
        <section class="border-t border-[#E5E0D8] bg-[#F9F6F1] py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="font-sans text-3xl font-bold tracking-tight text-[#2B2520] sm:text-4xl">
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
                            <h3 class="mt-5 font-sans text-base font-bold text-[#2B2520]">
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

        {{-- 4. Write Us a Message (Interactive Fill-in-the-Blank WhatsApp Form) --}}
        <section id="inquiry" class="scroll-mt-24 border-t border-[#E5E0D8] bg-[#39302A] py-16 text-[#FAF7F2] sm:py-24">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="font-sans text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Write us a message
                    </h2>
                    <p class="mt-3 text-sm text-[#D3C9C1] sm:text-base">
                        Fill in the blanks below and send your inquiry directly to our WhatsApp.
                    </p>
                </div>

                <form @submit.prevent="window.open(buildWhatsAppUrl(), '_blank', 'noopener')"
                      class="mt-10 rounded-3xl border border-white/10 bg-[#2C2420]/70 p-6 shadow-sm sm:p-10">
                    <div class="text-lg leading-[2.35] font-normal text-[#EADCC7] sm:text-xl sm:leading-[2.45]">
                        <span>Hello Decak! I'm</span>
                        <input type="text"
                               x-model="customerName"
                               aria-label="Your name or company"
                               placeholder="name or company"
                               class="mx-1 inline-block w-48 rounded-lg border border-white/25 bg-white/10 px-3 py-1 text-base text-white placeholder-[#A99E96] focus:border-[#E3A68D] focus:bg-white/15 focus:ring-2 focus:ring-[#E3A68D]/30 sm:w-56">
                        <span>from</span>
                        <input type="text"
                               x-model="customerLocation"
                               aria-label="Your city and country"
                               placeholder="city, country"
                               class="mx-1 inline-block w-44 rounded-lg border border-white/25 bg-white/10 px-3 py-1 text-base text-white placeholder-[#A99E96] focus:border-[#E3A68D] focus:bg-white/15 focus:ring-2 focus:ring-[#E3A68D]/30 sm:w-52">
                        <span>. I'd like to ask about</span>
                        <select x-model="selectedCategory"
                                aria-label="Service category"
                                class="mx-1 inline-block rounded-lg border border-white/25 bg-[#39302A] px-3 py-1.5 text-base font-medium text-white focus:border-[#E3A68D] focus:ring-2 focus:ring-[#E3A68D]/30">
                            @foreach ($waysToWork as $way)
                                <option value="{{ $way['name'] }}">{{ $way['name'] }}</option>
                            @endforeach
                        </select>
                        <span>. I need around</span>
                        <input type="text"
                               x-model="quantity"
                               aria-label="Estimated quantity"
                               placeholder="how many?"
                               class="mx-1 inline-block w-36 rounded-lg border border-white/25 bg-white/10 px-3 py-1 text-base text-white placeholder-[#A99E96] focus:border-[#E3A68D] focus:bg-white/15 focus:ring-2 focus:ring-[#E3A68D]/30 sm:w-40">
                        <span>by</span>
                        <input type="text"
                               x-model="timeline"
                               aria-label="Target timeline or date"
                               placeholder="by when?"
                               class="mx-1 inline-block w-36 rounded-lg border border-white/25 bg-white/10 px-3 py-1 text-base text-white placeholder-[#A99E96] focus:border-[#E3A68D] focus:bg-white/15 focus:ring-2 focus:ring-[#E3A68D]/30 sm:w-40">
                        <span>. My idea is</span>
                        <input type="text"
                               x-model="ideaDetails"
                               aria-label="Colors, fabric, or occasion"
                               placeholder="colors, fabric, occasion"
                               class="mx-1 inline-block w-full rounded-lg border border-white/25 bg-white/10 px-3 py-1 text-base text-white placeholder-[#A99E96] focus:border-[#E3A68D] focus:bg-white/15 focus:ring-2 focus:ring-[#E3A68D]/30 sm:w-72">
                        <span>.</span>
                    </div>

                    <div class="mt-8 flex flex-col items-center justify-center gap-4 border-t border-white/10 pt-8 sm:flex-row sm:justify-between">
                        <button type="submit"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2.5 rounded-full bg-[#C86D51] px-8 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#A8543B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:w-auto">
                            <span>Send on WhatsApp</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M5 12h14m0 0-5-5m5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <p class="text-sm text-[#D3C9C1]">
                            or mail
                            <a href="mailto:decakhandmade@gmail.com"
                               class="font-medium text-white underline underline-offset-4 transition-colors hover:text-[#F0C9B9]">
                                decakhandmade@gmail.com
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </section>

        {{-- 5. Our Milestones & FAQs Split Banner --}}
        <section>
            <div class="grid w-full grid-cols-1 md:grid-cols-2">
                {{-- Left: Our Milestones --}}
                <a href="{{ route('story.index') }}"
                   class="group flex min-h-[320px] flex-col justify-between bg-[#2B2520] px-8 py-20 text-white transition-colors hover:bg-[#39302A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-4px] focus-visible:outline-[#C86D51] sm:min-h-[380px] sm:px-16 sm:py-24">
                    <div>
                        <p class="text-xs font-medium text-[#A99E96]">Photo Placeholder — Exhibition &amp; Milestones</p>
                        <h2 class="mt-3 font-sans text-3xl font-bold text-white sm:text-4xl">
                            Our Milestones
                        </h2>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-[#D3C9C1] sm:text-base">
                            See where Decak has been since 2019, from our first exhibition to Trade Expo Indonesia.
                        </p>
                    </div>
                    <div class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#F0C9B9]">
                        <span>Explore Our Story</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/20 transition-transform group-hover:translate-x-1" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14m0 0-5-5m5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                </a>

                {{-- Right: FAQs --}}
                <a href="{{ route('customer-care') }}#faqs"
                   class="group flex min-h-[320px] flex-col justify-between bg-[#F3EBDF] px-8 py-20 text-[#2B2520] transition-colors hover:bg-[#EADCC7] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-4px] focus-visible:outline-[#B86B4B] sm:min-h-[380px] sm:px-16 sm:py-24">
                    <div>
                        <p class="text-xs font-medium text-[#7A6F68]">Customer Care</p>
                        <h2 class="mt-3 font-sans text-3xl font-bold text-[#2B2520] sm:text-4xl">
                            FAQs
                        </h2>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-[#5C554F] sm:text-base">
                            Find out more about ordering, shipping, payment, and product care.
                        </p>
                    </div>
                    <div class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#B86B4B]">
                        <span>Read FAQs</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#B86B4B]/35 bg-white/60 transition-transform group-hover:translate-x-1" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14m0 0-5-5m5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                </a>
            </div>
        </section>
    </div>
@endsection
