@extends('layouts.catalog')

@section('title', 'Customer Care')

@section('content')
    <section class="bg-[#F9F6F1] py-14 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="border-b border-[#E5E0D8] pb-8">
                <span class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-600">
                    <span class="h-px w-8 bg-brand-400"></span>
                    Customer Care
                </span>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    How Can We Help You?
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted">
                    Everything you need to know about ordering, shipping, payment, and caring for your handmade Decak pieces.
                </p>

                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="#how-to-order" class="rounded-full border border-[#D6CFC5] bg-white px-4 py-1.5 text-xs font-medium text-ink transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B]">How to Order</a>
                    <a href="#shipping" class="rounded-full border border-[#D6CFC5] bg-white px-4 py-1.5 text-xs font-medium text-ink transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B]">Shipping &amp; Delivery</a>
                    <a href="#payment" class="rounded-full border border-[#D6CFC5] bg-white px-4 py-1.5 text-xs font-medium text-ink transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B]">Payment Information</a>
                    <a href="#product-care" class="rounded-full border border-[#D6CFC5] bg-white px-4 py-1.5 text-xs font-medium text-ink transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B]">Product Care</a>
                    <a href="#faqs" class="rounded-full border border-[#D6CFC5] bg-white px-4 py-1.5 text-xs font-medium text-ink transition-colors hover:border-[#B86B4B] hover:text-[#B86B4B]">FAQs</a>
                </div>
            </div>

            <div class="mt-10 space-y-8">
                <article id="how-to-order" class="scroll-mt-28 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-[#E5E0D8]/80 sm:p-8">
                    <h2 class="text-lg font-semibold text-ink">1. How to Order</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Browse our collection on the <a href="{{ route('catalog.index') }}" class="font-medium text-[#B86B4B] underline underline-offset-4">Shop</a> page, select your preferred item, variant, or customization option, and add it to your cart to proceed to checkout. For custom orders or bulk inquiries, you can also reach us directly via WhatsApp.
                    </p>
                </article>

                <article id="shipping" class="scroll-mt-28 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-[#E5E0D8]/80 sm:p-8">
                    <h2 class="text-lg font-semibold text-ink">2. Shipping &amp; Delivery</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        All orders are carefully packed and dispatched from our studio in Surabaya. Ready-stock items are shipped within 1–2 business days, while made-to-order or custom pieces require 3–7 business days of crafting before shipment.
                    </p>
                </article>

                <article id="payment" class="scroll-mt-28 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-[#E5E0D8]/80 sm:p-8">
                    <h2 class="text-lg font-semibold text-ink">3. Payment Information</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        We support secure online payments through Midtrans (Virtual Account, QRIS, e-wallet, and bank transfer). Order confirmation is processed automatically once payment is verified.
                    </p>
                </article>

                <article id="product-care" class="scroll-mt-28 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-[#E5E0D8]/80 sm:p-8">
                    <h2 class="text-lg font-semibold text-ink">4. Product Care</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        To preserve the texture, color, and stitching of our handmade textiles, we recommend gentle hand washing with mild detergent in cold water. Avoid bleach and tumble drying, and air-dry in the shade.
                    </p>
                </article>

                <article id="faqs" class="scroll-mt-28 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-[#E5E0D8]/80 sm:p-8">
                    <h2 class="text-lg font-semibold text-ink">5. Frequently Asked Questions (FAQs)</h2>
                    <dl class="mt-4 space-y-4 text-sm">
                        <div>
                            <dt class="font-semibold text-ink">Can I request custom colors, sizes, or corporate souvenirs?</dt>
                            <dd class="mt-1 text-muted">Yes! We accept custom production, corporate gifts, and wholesale orders. Contact us via WhatsApp to discuss your requirements.</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-ink">Can I visit the studio directly?</dt>
                            <dd class="mt-1 text-muted">You are welcome to visit us at Jl. Bendul Merisi Airdas No.64C, Surabaya (Tue–Fri 10.00–18.00 WIB, Sat–Sun 10.00–17.00 WIB).</dd>
                        </div>
                    </dl>
                </article>
            </div>
        </div>
    </section>
@endsection
