@extends('layouts.app')
@section('title', 'About Us | Waterlift Energy Limited')
@section('meta_description', 'Learn about Waterlift Energy Limited — Nairobi-based supplier of water and energy solutions for homes and businesses across Kenya.')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-dark-text mb-4">About Waterlift Energy Limited</h1>
    <p class="text-lg text-muted mb-8">Supplying reliable water and energy solutions to Kenyan homes and businesses.</p>

    {{-- Hero image --}}
    <div class="rounded-2xl overflow-hidden mb-10 aspect-video">
        <img src="/images/hero-3.png" alt="Waterlift Energy — Water and energy solutions in Kenya"
             class="w-full h-full object-cover">
    </div>

    <div class="prose max-w-none text-dark-text leading-relaxed space-y-4 mb-10">
        <p>Waterlift Energy Limited is a Nairobi-based supplier specialising in elevated water towers, solar water heaters, heatpumps, and booster pumps. We supply quality products at competitive prices, backed by professional installation support.</p>
        <p>Our mission is to make reliable water and energy solutions accessible to every Kenyan household and business — from residential installations in Nairobi estates to commercial projects across the country.</p>
        <p>All products are sourced from trusted manufacturers and come with full warranty support. Our technical team is on hand to advise on the right solution for your needs and ensure professional installation.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
        <div class="bg-surface rounded-xl p-6">
            <h2 class="font-bold text-brand text-xl mb-2">What We Supply</h2>
            <ul class="text-muted text-sm space-y-1">
                <li>• Elevated water storage towers</li>
                <li>• Solar water heating systems</li>
                <li>• Heat pump water heaters</li>
                <li>• Water pressure booster pumps</li>
            </ul>
        </div>
        <div class="bg-surface rounded-xl p-6">
            <h2 class="font-bold text-brand text-xl mb-2">Service Coverage</h2>
            <p class="text-muted text-sm">We supply and install across major counties in Kenya, with our primary service centre based in Nairobi. Contact us for coverage in your area.</p>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('contact') }}" class="inline-block bg-accent hover:bg-accent-dark text-white font-bold px-8 py-3 rounded-lg transition-colors">
            Get In Touch
        </a>
    </div>
</div>
@endsection
