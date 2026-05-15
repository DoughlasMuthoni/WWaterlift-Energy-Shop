@extends('layouts.app')
@section('title', 'About Us | Waterlift Energy Limited')
@section('meta_description', 'Learn about Waterlift Energy Limited — Nairobi-based supplier of solar solutions, steel tank towers, borehole accessories, and water systems for homes and businesses across Kenya.')

@section('content')

{{-- Hero --}}
<div class="relative bg-brand overflow-hidden">
    <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/5"></div>
    <div class="absolute bottom-0 left-10 w-48 h-48 rounded-full bg-accent/20"></div>
    <div class="absolute top-10 left-1/2 w-24 h-24 rounded-full bg-white/5"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-2xl">
            <p class="text-accent text-xs font-bold uppercase tracking-widest mb-3">About Us</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight mb-5">
                Kenya's Trusted Water & Solar Solutions Partner
            </h1>
            <p class="text-white/70 text-base sm:text-lg leading-relaxed">
                Waterlift Energy Limited is a Nairobi-based supplier of solar solutions, steel tank towers, borehole accessories, and water systems — built for Kenyan homes and businesses.
            </p>
        </div>
    </div>
</div>

{{-- Stats bar --}}
<div class="bg-accent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
            <div>
                <p class="text-white font-extrabold text-3xl sm:text-4xl">4+</p>
                <p class="text-white/80 text-xs font-medium mt-1 uppercase tracking-wide">Product Categories</p>
            </div>
            <div>
                <p class="text-white font-extrabold text-3xl sm:text-4xl">47</p>
                <p class="text-white/80 text-xs font-medium mt-1 uppercase tracking-wide">Counties Served</p>
            </div>
            <div>
                <p class="text-white font-extrabold text-3xl sm:text-4xl">100%</p>
                <p class="text-white/80 text-xs font-medium mt-1 uppercase tracking-wide">Genuine Products</p>
            </div>
            <div>
                <p class="text-white font-extrabold text-3xl sm:text-4xl">24h</p>
                <p class="text-white/80 text-xs font-medium mt-1 uppercase tracking-wide">Response Time</p>
            </div>
        </div>
    </div>
</div>

{{-- Our story --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <p class="text-accent text-xs font-bold uppercase tracking-widest mb-3">Our Story</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-dark-text leading-tight mb-6">
                Making Reliable Water & Solar Solutions Accessible to Every Kenyan
            </h2>
            <div class="space-y-4 text-muted text-sm leading-relaxed">
                <p>Waterlift Energy Limited was founded with a clear mission: to bridge the gap between quality water and energy infrastructure and the Kenyan market. We specialise in solar solutions, steel tank towers, borehole accessories, and water pressure systems — the full suite of what Kenyan homes and businesses need.</p>
                <p>We source all our products from trusted manufacturers and subject them to rigorous quality checks before they reach our customers. Every product we sell comes with full warranty support and the backing of our technical team.</p>
                <p>From residential borehole setups in Nairobi estates to large-scale solar and water tower installations across the country, we have built a reputation for quality, reliability, and genuine after-sales support.</p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors">
                    Browse Products
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 border border-border text-dark-text hover:border-brand hover:text-brand font-semibold px-6 py-3 rounded-xl text-sm transition-colors">
                    Contact Us
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="rounded-2xl overflow-hidden aspect-[4/3] shadow-xl">
                <img src="/images/hero-3.png" alt="Waterlift Energy — Water and energy solutions in Kenya"
                     class="w-full h-full object-cover">
            </div>
            {{-- Floating badge --}}
            <div class="absolute -bottom-4 -left-4 bg-white border border-border rounded-2xl px-5 py-4 shadow-lg">
                <p class="text-xs text-muted font-medium">Proudly</p>
                <p class="text-brand font-extrabold text-sm leading-tight">Kenya-Based</p>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-lg">🇰🇪</span>
                    <span class="text-xs text-muted">Nairobi, Kenya</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- What we supply --}}
<div class="bg-surface py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-accent text-xs font-bold uppercase tracking-widest mb-2">Our Products</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-dark-text">What We Supply</h2>
            <p class="text-muted text-sm mt-3 max-w-lg mx-auto">Every product is available online with professional installation support nationwide.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- Solar Solutions --}}
            <a href="{{ route('products.index', ['category' => 'solar-water-heaters']) }}"
               class="group bg-white rounded-2xl border border-border p-6 hover:border-brand hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 rounded-2xl bg-accent/10 flex items-center justify-center mx-auto mb-4 group-hover:bg-accent transition-colors">
                    <svg class="w-7 h-7 text-accent group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-dark-text text-sm mb-1 group-hover:text-brand transition-colors">Solar Solutions</h3>
                <p class="text-xs text-muted leading-relaxed">Solar water heaters and solar-powered systems for homes and commercial use</p>
                <span class="mt-3 inline-block text-xs font-semibold text-accent group-hover:underline">Shop →</span>
            </a>

            {{-- Steel Tank Towers --}}
            <a href="{{ route('products.index', ['category' => 'elevated-towers']) }}"
               class="group bg-white rounded-2xl border border-border p-6 hover:border-brand hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 rounded-2xl bg-brand/10 flex items-center justify-center mx-auto mb-4 group-hover:bg-brand transition-colors">
                    <svg class="w-7 h-7 text-brand group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-dark-text text-sm mb-1 group-hover:text-brand transition-colors">Steel Tank Towers</h3>
                <p class="text-xs text-muted leading-relaxed">Galvanised steel elevated water storage towers for reliable water supply</p>
                <span class="mt-3 inline-block text-xs font-semibold text-accent group-hover:underline">Shop →</span>
            </a>

            {{-- Borehole Accessories --}}
            <a href="{{ route('products.index') }}"
               class="group bg-white rounded-2xl border border-border p-6 hover:border-brand hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 rounded-2xl bg-success/10 flex items-center justify-center mx-auto mb-4 group-hover:bg-success transition-colors">
                    <svg class="w-7 h-7 text-success group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-dark-text text-sm mb-1 group-hover:text-brand transition-colors">Borehole Accessories</h3>
                <p class="text-xs text-muted leading-relaxed">Submersible pumps, pipes, casing, and all accessories for borehole systems</p>
                <span class="mt-3 inline-block text-xs font-semibold text-accent group-hover:underline">Shop →</span>
            </a>

            {{-- Water Pumps --}}
            <a href="{{ route('products.index', ['category' => 'booster-pumps']) }}"
               class="group bg-white rounded-2xl border border-border p-6 hover:border-brand hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 rounded-2xl bg-brand/10 flex items-center justify-center mx-auto mb-4 group-hover:bg-brand transition-colors">
                    <svg class="w-7 h-7 text-brand group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-dark-text text-sm mb-1 group-hover:text-brand transition-colors">Water Pumps</h3>
                <p class="text-xs text-muted leading-relaxed">Booster and pressure pumps to deliver consistent water flow across your property</p>
                <span class="mt-3 inline-block text-xs font-semibold text-accent group-hover:underline">Shop →</span>
            </a>

        </div>
    </div>
</div>

{{-- Why choose us --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="text-center mb-12">
        <p class="text-accent text-xs font-bold uppercase tracking-widest mb-2">Why Waterlift</p>
        <h2 class="text-2xl sm:text-3xl font-bold text-dark-text">Built on Trust & Quality</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="flex gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-brand/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-dark-text text-sm mb-1">Full Warranty Coverage</h3>
                <p class="text-xs text-muted leading-relaxed">Every product comes with manufacturer warranty. We handle all warranty claims on your behalf.</p>
            </div>
        </div>

        <div class="flex gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-dark-text text-sm mb-1">Kenya-Based & Local</h3>
                <p class="text-xs text-muted leading-relaxed">We are based in Nairobi and understand the unique needs of the Kenyan market and climate.</p>
            </div>
        </div>

        <div class="flex gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-dark-text text-sm mb-1">Professional Installation</h3>
                <p class="text-xs text-muted leading-relaxed">Our trained technicians handle delivery and installation for a seamless experience from order to operation.</p>
            </div>
        </div>

        <div class="flex gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-brand/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-dark-text text-sm mb-1">Genuine Products Only</h3>
                <p class="text-xs text-muted leading-relaxed">We source directly from trusted manufacturers. No imitations, no shortcuts — only products we stand behind.</p>
            </div>
        </div>

        <div class="flex gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-dark-text text-sm mb-1">Secure Online Payments</h3>
                <p class="text-xs text-muted leading-relaxed">Pay via M-Pesa, Visa, Mastercard, or Airtel Money through our secure PesaPal checkout.</p>
            </div>
        </div>

        <div class="flex gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-dark-text text-sm mb-1">Expert Technical Support</h3>
                <p class="text-xs text-muted leading-relaxed">Our team is available to answer your questions and guide you to the right solution for your specific situation.</p>
            </div>
        </div>

    </div>
</div>

{{-- Coverage banner --}}
<div class="bg-brand/5 border-y border-brand/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <p class="text-accent text-xs font-bold uppercase tracking-widest mb-3">Service Coverage</p>
                <h2 class="text-2xl font-bold text-dark-text mb-4">Serving All 47 Counties</h2>
                <p class="text-muted text-sm leading-relaxed mb-5">
                    While our primary service centre is in Nairobi, we supply and arrange installation across Kenya. Whether you're in Mombasa, Kisumu, Nakuru, or a rural county — we can get the right solution to you.
                </p>
                <p class="text-muted text-sm leading-relaxed">
                    Shipping costs are discussed after order placement and quoted based on your specific location. Contact us if you need a delivery estimate before ordering.
                </p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach(['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Machakos','Nyeri','Meru','Kakamega','Kisii','Malindi'] as $county)
                <div class="bg-white border border-border rounded-lg px-3 py-2 text-xs font-medium text-dark-text flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span>
                    {{ $county }}
                </div>
                @endforeach
                <div class="bg-brand border border-brand rounded-lg px-3 py-2 text-xs font-medium text-white flex items-center gap-2 col-span-2 sm:col-span-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-white flex-shrink-0"></span>
                    + 35 more
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bottom CTA --}}
<div class="bg-brand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-4">Ready to Get Started?</h2>
        <p class="text-white/70 text-sm mb-8 max-w-md mx-auto">Browse our full product range and order online — or reach out and our team will guide you to the right solution.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-dark text-white font-bold px-8 py-3.5 rounded-xl text-sm transition-colors">
                Shop All Products
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="{{ route('contact') }}"
               class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-bold px-8 py-3.5 rounded-xl text-sm transition-colors border border-white/20">
                Talk to Our Team
            </a>
        </div>
    </div>
</div>

@endsection
