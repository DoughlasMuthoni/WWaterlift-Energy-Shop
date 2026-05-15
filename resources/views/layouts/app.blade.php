<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Waterlift Energy Limited | Water & Energy Solutions in Kenya')</title>
    <meta name="description" content="@yield('meta_description', 'Waterlift Energy Limited — supplying elevated towers, solar water heaters, heatpumps, and booster pumps across Kenya.')">

    <meta property="og:site_name" content="Waterlift Energy Limited">
    <meta property="og:title" content="@yield('title', 'Waterlift Energy Limited')">
    <meta property="og:description" content="@yield('meta_description', 'Water and energy solutions in Kenya.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="@yield('og_image', config('app.url') . '/images/og-image.png')">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Waterlift Energy Limited — Water & Energy Solutions in Kenya">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Waterlift Energy Limited')">
    <meta name="twitter:description" content="@yield('meta_description', 'Water and energy solutions in Kenya.')">
    <meta name="twitter:image" content="@yield('og_image', config('app.url') . '/images/og-image.png')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <link rel="icon" type="image/png" href="/images/logo.png">
    <link rel="shortcut icon" href="/images/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <script>
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            'pageType': '{{ $pageType ?? 'other' }}',
            'pageName': '{{ $pageName ?? '' }}',
        });
        @yield('datalayer_init')
    </script>

    @if(config('gtm.container_id'))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ config('gtm.container_id') }}');</script>
    @endif

    @stack('head')
</head>
<body class="bg-white font-sans text-dark-text antialiased">

@if(config('gtm.container_id'))
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('gtm.container_id') }}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif

<header class="sticky top-0 z-50 bg-white border-b border-border shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <img src="/images/logo.png" alt="Waterlift Energy" class="h-10 w-auto">
            </a>

            {{-- Center: nav links + search (desktop only) --}}
            <div class="hidden md:flex flex-1 items-center justify-between min-w-0 px-4">
                <nav class="flex items-center gap-6 text-sm font-medium">
                    <div class="relative group">
                        <button class="text-dark-text hover:text-brand flex items-center gap-1 py-5 focus-visible:ring-2 focus-visible:ring-brand rounded">
                            Products
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute top-full left-0 w-52 bg-white shadow-lg border border-border rounded-lg py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                            <a href="{{ route('products.index', ['category' => 'elevated-towers']) }}" class="block px-4 py-2 text-sm hover:bg-surface hover:text-brand">Elevated Towers</a>
                            <a href="{{ route('products.index', ['category' => 'solar-water-heaters']) }}" class="block px-4 py-2 text-sm hover:bg-surface hover:text-brand">Solar Water Heaters</a>
                            <a href="{{ route('products.index', ['category' => 'heatpumps']) }}" class="block px-4 py-2 text-sm hover:bg-surface hover:text-brand">Heatpumps</a>
                            <a href="{{ route('products.index', ['category' => 'booster-pumps']) }}" class="block px-4 py-2 text-sm hover:bg-surface hover:text-brand">Booster Pumps</a>
                            <div class="border-t border-border mt-1 pt-1">
                                <a href="{{ route('products.index') }}" class="block px-4 py-2 text-sm text-accent font-medium hover:bg-surface">All Products →</a>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('about') }}" class="text-dark-text hover:text-brand">About</a>
                    <a href="{{ route('blog.index') }}" class="text-dark-text hover:text-brand">Blog</a>
                    <a href="{{ route('contact') }}" class="text-dark-text hover:text-brand">Contact</a>
                    <a href="{{ route('orders.track') }}" class="text-dark-text hover:text-brand">Track Order</a>
                </nav>

                {{-- Search bar --}}
                <form action="{{ route('search') }}" method="GET" class="w-44 xl:w-56 ml-4 flex items-center border border-border rounded-full bg-surface overflow-hidden transition-colors focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/30 hover:border-brand/40">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Search products…"
                           class="flex-1 min-w-0 pl-5 pr-2 py-1.5 text-sm text-dark-text bg-transparent focus:outline-none placeholder:text-[#B0B7C3] placeholder:font-normal">
                    <button type="submit" aria-label="Search"
                            class="flex-shrink-0 flex items-center justify-center w-8 h-8 mr-0.5 rounded-full bg-brand hover:bg-brand/90 transition-colors">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>
            </div>

            {{-- Right: auth + cart + mobile controls --}}
            <div class="flex items-center gap-3 flex-shrink-0">
                @auth
                @php $wishlistCount = \App\Models\WishlistItem::where('user_id', auth()->id())->count(); @endphp
                <div x-data="{ count: {{ $wishlistCount }} }"
                     @wishlist-updated.window="count = Math.max(0, count + $event.detail.delta)"
                     class="flex relative items-center">
                    <a href="{{ route('account.wishlist') }}" class="p-2 text-muted hover:text-brand" aria-label="Wishlist">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </a>
                    <span x-show="count > 0"
                          x-text="count > 9 ? '9+' : count"
                          style="{{ $wishlistCount > 0 ? '' : 'display:none' }}"
                          class="pointer-events-none absolute top-0 right-0 bg-accent text-white text-[10px] leading-none rounded-full min-w-[16px] h-4 flex items-center justify-center font-bold px-0.5">
                    </span>
                </div>
                <a href="{{ route('account.dashboard') }}" class="hidden md:block text-sm text-muted hover:text-brand">My Account</a>
                @else
                <a href="{{ route('login') }}" class="hidden md:block text-sm text-muted hover:text-brand">Login</a>
                @endauth

                @livewire('cart-icon')

                <a href="{{ route('search') }}" class="md:hidden p-2 text-dark-text hover:text-brand" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </a>
                <button id="mobile-nav-toggle" class="md:hidden p-2 text-dark-text focus-visible:ring-2 focus-visible:ring-brand rounded" aria-label="Toggle menu" aria-expanded="false">
                    <svg id="mobile-icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="mobile-icon-close" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-nav-menu" class="md:hidden border-t border-border bg-white px-4 py-4 space-y-2" style="display:none">
        <a href="{{ route('products.index') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">All Products</a>
        <a href="{{ route('products.index', ['category' => 'elevated-towers']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Elevated Towers</a>
        <a href="{{ route('products.index', ['category' => 'solar-water-heaters']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Solar Water Heaters</a>
        <a href="{{ route('products.index', ['category' => 'heatpumps']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Heatpumps</a>
        <a href="{{ route('products.index', ['category' => 'booster-pumps']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Booster Pumps</a>
        <a href="{{ route('about') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">About</a>
        <a href="{{ route('blog.index') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Blog</a>
        <a href="{{ route('contact') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Contact</a>
        <a href="{{ route('orders.track') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Track Order</a>
        @auth
        <a href="{{ route('account.dashboard') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">My Account</a>
        <a href="{{ route('account.wishlist') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Wishlist</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="block py-2 text-sm text-muted hover:text-brand text-left">Logout</button>
        </form>
        @else
        <a href="{{ route('login') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Login / Register</a>
        @endauth
    </div>
</header>

<main>
    @yield('content')
    {{ $slot ?? '' }}
</main>

@php
use App\Helpers\SiteSetting;
$footerPhone   = SiteSetting::get('footer_phone', '+254 700 000 000');
$footerEmail   = SiteSetting::get('footer_email', 'info@waterliftenergy.co.ke');
$footerAddress = SiteSetting::get('footer_address', 'Nairobi, Kenya');
$footerTagline = SiteSetting::get('footer_tagline', 'Your trusted supplier of water and energy solutions in Kenya.');
@endphp
<footer class="bg-brand text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="mb-4">
                    <div class="bg-white rounded-lg px-3 py-1.5 inline-flex">
                        <img src="/images/logo.png" alt="Waterlift Energy" class="h-10 w-auto">
                    </div>
                </div>
                <p class="text-white/70 text-sm">{{ $footerTagline }}</p>
            </div>
            <div>
                <h3 class="font-semibold mb-3">Quick Links</h3>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="{{ route('products.index') }}" class="hover:text-accent">All Products</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-accent">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-accent">Contact</a></li>
                    <li><a href="{{ route('privacy-policy') }}" class="hover:text-accent">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-accent">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('shipping-policy') }}" class="hover:text-accent">Shipping Policy</a></li>
                    <li><a href="{{ route('refund-policy') }}" class="hover:text-accent">Refund Policy</a></li>
                    <li><a href="{{ route('return-policy') }}" class="hover:text-accent">Return Policy</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold mb-3">Contact</h3>
                <ul class="space-y-2 text-sm text-white/70">
                    @if($footerAddress)
                    <li>{{ $footerAddress }}</li>
                    @endif
                    @if($footerPhone)
                    <li><a href="tel:{{ preg_replace('/\s+/', '', $footerPhone) }}" class="hover:text-accent">{{ $footerPhone }}</a></li>
                    @endif
                    @if($footerEmail)
                    <li><a href="mailto:{{ $footerEmail }}" class="hover:text-accent">{{ $footerEmail }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/20 mt-8 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-white/50">
            <p>&copy; {{ date('Y') }} Waterlift Energy Limited. All rights reserved.</p>
            <a href="{{ route('orders.track') }}" class="hover:text-accent">Track Order</a>
        </div>
    </div>
</footer>

{{-- WhatsApp floating button --}}
@php $waNumber = \App\Helpers\SiteSetting::get('whatsapp_number', '254700000000'); @endphp
<div x-data="{ hovered: false }"
     class="fixed bottom-6 left-6 z-50 flex items-center gap-3"
     style="filter: drop-shadow(0 4px 16px rgba(37,211,102,0.35))">

    <a href="https://wa.me/{{ $waNumber }}"
       target="_blank"
       rel="noopener noreferrer"
       @mouseenter="hovered = true"
       @mouseleave="hovered = false"
       aria-label="Chat with us on WhatsApp"
       class="w-14 h-14 rounded-full flex-shrink-0 flex items-center justify-center transition-transform duration-200 hover:scale-110 focus-visible:ring-4 focus-visible:ring-green-400"
       style="background:#25D366">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-white">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    <span x-show="hovered"
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 -translate-x-2"
          x-transition:enter-end="opacity-100 translate-x-0"
          x-transition:leave="transition ease-in duration-150"
          x-transition:leave-start="opacity-100 translate-x-0"
          x-transition:leave-end="opacity-0 -translate-x-2"
          style="display:none"
          class="bg-white text-dark-text text-sm font-medium px-3 py-2 rounded-xl shadow-lg whitespace-nowrap border border-border">
        Chat with us on WhatsApp
    </span>
</div>

{{-- Bot widget --}}
<script src="https://bot.waterabundanceafrica.org/static/widget.js" data-bot="1MtcanKiEgnG-U-rIFjfvwT9Q_qYoRRd"></script>

<script>
(function () {
    var btn  = document.getElementById('mobile-nav-toggle');
    var menu = document.getElementById('mobile-nav-menu');
    var ico  = document.getElementById('mobile-icon-menu');
    var icX  = document.getElementById('mobile-icon-close');
    if (!btn || !menu) return;
    var open = false;
    btn.addEventListener('click', function () {
        open = !open;
        menu.style.display = open ? 'block' : 'none';
        ico.style.display  = open ? 'none'  : '';
        icX.style.display  = open ? ''      : 'none';
        btn.setAttribute('aria-expanded', String(open));
    });
})();
</script>
@livewireScripts</script>
@stack('scripts')
</body>
</html>
