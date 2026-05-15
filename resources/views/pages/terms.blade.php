@extends('layouts.app')
@section('title', 'Terms & Conditions | Waterlift Energy Limited')
@section('meta_description', 'Terms and conditions for purchasing from Waterlift Energy Limited — purchase terms, returns, warranty policy, and PesaPal payment terms.')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-dark-text mb-2">Terms & Conditions</h1>
    <p class="text-muted text-sm mb-8">Last updated: {{ date('F Y') }}</p>
    <div class="prose max-w-none text-dark-text leading-relaxed space-y-6">
        <section>
            <h2 class="text-xl font-bold mb-2">1. Orders</h2>
            <p>All orders placed on this website are subject to acceptance and product availability. We reserve the right to decline or cancel any order. For made-to-order products, we will contact you to confirm specifications and delivery timelines before production begins.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">2. Pricing</h2>
            <p>All prices are displayed in Kenyan Shillings (KES) and are inclusive of VAT where applicable. Prices are subject to change without notice. The price at the time of order placement is the price charged.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">3. Payment</h2>
            <p>Payment is processed through PesaPal. We accept M-Pesa, credit/debit cards, and bank transfers via PesaPal's platform. Orders are confirmed only after successful payment verification.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">4. Delivery</h2>
            <p>Delivery timelines vary by product and location. Standard products are typically delivered within 3–7 business days in Nairobi, longer for upcountry. Made-to-order products (such as elevated towers) have lead times communicated at confirmation. Delivery fees are calculated at checkout.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">5. Returns & Warranty</h2>
            <p>Products may be returned within 14 days of delivery if they are in original condition and packaging. Defective products are covered by the manufacturer's warranty. Contact us within 48 hours of delivery to report any damage or defects.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">6. Limitation of Liability</h2>
            <p>Waterlift Energy Limited's liability is limited to the value of the product purchased. We are not liable for indirect or consequential losses arising from product use.</p>
        </section>
    </div>
</div>
@endsection
