<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Waterlift Energy Limited | Water & Energy Solutions in Kenya')</title>
    <meta name="description" content="@yield('meta_description', 'Waterlift Energy Limited — supplying elevated towers, solar water heaters, heatpumps, and booster pumps across Kenya.')">

    <meta property="og:title" content="@yield('title', 'Waterlift Energy Limited')">
    <meta property="og:description" content="@yield('meta_description', 'Water and energy solutions in Kenya.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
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

<header class="sticky top-0 z-50 bg-white border-b border-border shadow-sm" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <img src="/images/logo.png" alt="Waterlift Energy" class="h-10 w-auto">
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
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
                <a href="{{ route('contact') }}" class="text-dark-text hover:text-brand">Contact</a>
                <a href="{{ route('orders.track') }}" class="text-dark-text hover:text-brand">Track Order</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                <a href="{{ route('account.dashboard') }}" class="hidden md:block text-sm text-muted hover:text-brand">My Account</a>
                @else
                <a href="{{ route('login') }}" class="hidden md:block text-sm text-muted hover:text-brand">Login</a>
                @endauth

                @livewire('cart-icon')

                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 text-dark-text focus-visible:ring-2 focus-visible:ring-brand rounded" aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="mobileOpen" x-transition class="md:hidden border-t border-border bg-white px-4 py-4 space-y-2">
        <a href="{{ route('products.index') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">All Products</a>
        <a href="{{ route('products.index', ['category' => 'elevated-towers']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Elevated Towers</a>
        <a href="{{ route('products.index', ['category' => 'solar-water-heaters']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Solar Water Heaters</a>
        <a href="{{ route('products.index', ['category' => 'heatpumps']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Heatpumps</a>
        <a href="{{ route('products.index', ['category' => 'booster-pumps']) }}" class="block py-2 text-sm text-muted hover:text-brand pl-3">— Booster Pumps</a>
        <a href="{{ route('about') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">About</a>
        <a href="{{ route('contact') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Contact</a>
        <a href="{{ route('orders.track') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">Track Order</a>
        @auth
        <a href="{{ route('account.dashboard') }}" class="block py-2 text-sm font-medium text-dark-text hover:text-brand">My Account</a>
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
                    <li><a href="{{ route('terms') }}" class="hover:text-accent">Terms & Conditions</a></li>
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

@livewireScripts
@stack('scripts')
</body>
</html>
