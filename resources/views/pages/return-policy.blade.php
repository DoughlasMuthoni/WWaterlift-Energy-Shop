@extends('layouts.app')

@section('title', 'Return Policy | Waterlift Energy Limited')
@section('meta_description', 'Read Waterlift Energy\'s return policy. Learn how to return a product, warranty claims, and our conditions for accepted returns.')

@section('content')
<main class="bg-white min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <nav class="text-xs text-muted mb-8 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Home</a>
            <span>/</span>
            <span class="text-dark-text font-medium">Return Policy</span>
        </nav>

        <h1 class="text-3xl font-bold text-dark-text mb-2">Return Policy</h1>
        <p class="text-xs text-muted mb-10">Last updated: {{ date('F Y') }}</p>

        @php $content = \App\Helpers\SiteSetting::get('return_policy_content'); @endphp

        @if($content)
        <div class="policy-content">
            {!! Str::markdown($content) !!}
        </div>
        @else
        <div class="space-y-6 text-sm text-dark-text leading-relaxed">
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">How to Initiate a Return</h2>
                <p>If you wish to return a product, contact us within 7 days of receiving your order and provide:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 text-muted">
                    <li>Your order reference number</li>
                    <li>Reason for the return</li>
                    <li>Photos of the product (if damaged or defective)</li>
                </ul>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Conditions for Return</h2>
                <ul class="list-disc list-inside space-y-1 text-muted">
                    <li>Products must be in original, unused condition with original packaging.</li>
                    <li>Custom or made-to-order items are not eligible for return unless defective.</li>
                    <li>Products damaged due to improper installation are not covered.</li>
                </ul>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Return Logistics</h2>
                <p>If the return is due to a verified manufacturing defect, Waterlift Energy will arrange and cover return logistics. For other returns, the customer is responsible for return shipping costs.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Warranty Claims</h2>
                <p>All products carry manufacturer warranties. To make a warranty claim, contact us with your proof of purchase and a description of the defect. Our technical team will assess and advise on the next steps.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-dark-text mb-3">Contact Us</h2>
                <p>To start a return, please reach out via our <a href="{{ route('contact') }}" class="text-brand hover:underline">Contact page</a>.</p>
            </section>
        </div>
        @endif

    </div>
</main>
@endsection
