@extends('layouts.app')
@section('title', 'Privacy Policy | Waterlift Energy Limited')
@section('meta_description', 'Read the Waterlift Energy Limited privacy policy — how we collect, use, and protect your data including cookie and payment information.')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-dark-text mb-2">Privacy Policy</h1>
    <p class="text-muted text-sm mb-8">Last updated: {{ date('F Y') }}</p>

    <div class="prose max-w-none text-dark-text leading-relaxed space-y-6">
        <section>
            <h2 class="text-xl font-bold mb-2">1. Information We Collect</h2>
            <p>When you place an order or register on our website, we collect your name, email address, phone number, and delivery address. We may also collect anonymised usage data through analytics tools.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">2. How We Use Your Information</h2>
            <p>We use your information to process orders, send order confirmations, communicate about your delivery, and improve our website experience. We do not sell your personal data to third parties.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">3. Cookies and Tracking</h2>
            <p>This website uses Google Tag Manager (GTM) to manage analytics and advertising tags, including Google Analytics 4 (GA4) and Google Ads conversion tracking. These tools use cookies to measure site usage and ad performance. You can manage your cookie preferences via the consent banner shown on your first visit.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">4. Payment Processing</h2>
            <p>Payment is processed securely through PesaPal. We do not store your card or M-Pesa details. PesaPal's privacy policy applies to payment data collected during checkout.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">5. Data Retention</h2>
            <p>Order records are retained for seven years for accounting and legal compliance. You may request deletion of your account data at any time by contacting us.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">6. Your Rights</h2>
            <p>Under the Kenya Data Protection Act 2019, you have the right to access, correct, or delete your personal data. Contact us at <a href="mailto:info@waterliftenergy.co.ke" class="text-accent hover:underline">info@waterliftenergy.co.ke</a> to exercise these rights.</p>
        </section>
        <section>
            <h2 class="text-xl font-bold mb-2">7. Contact</h2>
            <p>For privacy concerns, contact Waterlift Energy Limited at <a href="mailto:info@waterliftenergy.co.ke" class="text-accent hover:underline">info@waterliftenergy.co.ke</a>.</p>
        </section>
    </div>
</div>
@endsection
