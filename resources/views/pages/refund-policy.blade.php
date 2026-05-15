@extends('layouts.app')

@section('title', 'Refund Policy | Waterlift Energy Limited')
@section('meta_description', 'Read Waterlift Energy\'s refund policy. We are committed to your satisfaction and will work with you to resolve any issues with your order.')

@section('content')
<main class="bg-white min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <nav class="text-xs text-muted mb-8 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Home</a>
            <span>/</span>
            <span class="text-dark-text font-medium">Refund Policy</span>
        </nav>

        <h1 class="text-3xl font-bold text-dark-text mb-2">Refund Policy</h1>
        <p class="text-xs text-muted mb-10">Last updated: {{ date('F Y') }}</p>

        @php $content = \App\Helpers\SiteSetting::get('refund_policy_content'); @endphp

        @if($content)
        <div class="policy-content">
            {!! Str::markdown($content) !!}
        </div>
        @else
        <div class="space-y-6 text-sm text-dark-text leading-relaxed">
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Overview</h2>
                <p>We are committed to your satisfaction. If you are not completely satisfied with your purchase, we are here to help. Please read this policy carefully before placing an order.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Eligibility for a Refund</h2>
                <p>To be eligible for a refund:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 text-muted">
                    <li>The item must be unused and in the same condition as received.</li>
                    <li>The refund request must be made within 7 days of delivery.</li>
                    <li>You must provide proof of purchase (order reference number).</li>
                </ul>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Non-Refundable Items</h2>
                <ul class="list-disc list-inside space-y-1 text-muted">
                    <li>Made-to-order and custom products cannot be refunded unless defective.</li>
                    <li>Installed products are not eligible for refund except where there is a verified manufacturing defect.</li>
                </ul>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Refund Process</h2>
                <ol class="list-decimal list-inside space-y-2 text-muted">
                    <li>Contact us with your order reference number and reason for the refund request.</li>
                    <li>Our team will review and respond within 2–3 business days.</li>
                    <li>Approved refunds are processed within 7–14 business days via the original payment method.</li>
                </ol>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Contact Us</h2>
                <p>To initiate a refund, please contact us via our <a href="{{ route('contact') }}" class="text-brand hover:underline">Contact page</a>.</p>
            </section>
        </div>
        @endif

    </div>
</main>
@endsection
