@extends('layouts.app')

@section('title', 'Shipping Policy | Waterlift Energy Limited')
@section('meta_description', 'Learn about Waterlift Energy\'s shipping and delivery policy. We deliver water towers, solar heaters, heatpumps and booster pumps across Kenya.')

@section('content')
<main class="bg-white min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <nav class="text-xs text-muted mb-8 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Home</a>
            <span>/</span>
            <span class="text-dark-text font-medium">Shipping Policy</span>
        </nav>

        <h1 class="text-3xl font-bold text-dark-text mb-2">Shipping Policy</h1>
        <p class="text-xs text-muted mb-10">Last updated: {{ date('F Y') }}</p>

        @php $content = \App\Helpers\SiteSetting::get('shipping_policy_content'); @endphp

        @if($content)
        <div class="policy-content">
            {!! Str::markdown($content) !!}
        </div>
        @else
        <div class="space-y-6 text-sm text-dark-text leading-relaxed">
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Delivery Coverage</h2>
                <p>Waterlift Energy delivers products across Kenya. We serve Nairobi and surrounding counties, with nationwide delivery for select products. Our logistics team will confirm your delivery zone at the time of order.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Delivery Timeframes</h2>
                <ul class="list-disc list-inside space-y-1 text-muted">
                    <li><strong class="text-dark-text">In-stock products:</strong> 3–7 business days</li>
                    <li><strong class="text-dark-text">Made-to-order products:</strong> 10–21 business days depending on specifications</li>
                </ul>
                <p class="mt-3 text-muted">Our team will contact you within 24 hours of payment confirmation to schedule delivery.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Delivery Charges</h2>
                <p>Delivery costs are calculated based on your location and the size/weight of the product. The exact delivery fee will be communicated to you before dispatch. For heavy items such as elevated water towers, a site visit may be required before delivery.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Installation</h2>
                <p>Professional installation is available for all products. Our technical team will coordinate an installation date with you at the time of delivery.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Contact Us</h2>
                <p>For delivery enquiries, contact us via phone or email as listed on our <a href="{{ route('contact') }}" class="text-brand hover:underline">Contact page</a>.</p>
            </section>
        </div>
        @endif

    </div>
</main>
@endsection
