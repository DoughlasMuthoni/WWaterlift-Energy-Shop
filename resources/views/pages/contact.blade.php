@extends('layouts.app')

@section('title', 'Contact Us | Waterlift Energy Limited')
@section('meta_description', 'Get in touch with Waterlift Energy Limited. Nairobi-based supplier of water and energy solutions.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-dark-text mb-2">Contact Us</h1>
    <p class="text-muted mb-8">We'd love to hear from you. Fill in the form and we'll get back to you within one business day.</p>

    @if(session('success'))
    <div class="bg-success/10 text-success font-medium px-4 py-3 rounded-lg mb-6" role="alert">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-dark-text mb-1">Full Name *</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" aria-describedby="name-error">
                @error('name') <p id="name-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-dark-text mb-1">Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" aria-describedby="email-error">
                @error('email') <p id="email-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-dark-text mb-1">Phone</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+254..." class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            </div>
            <div>
                <label for="subject" class="block text-sm font-medium text-dark-text mb-1">Subject</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            </div>
            <div>
                <label for="message" class="block text-sm font-medium text-dark-text mb-1">Message *</label>
                <textarea id="message" name="message" rows="5" required class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none" aria-describedby="message-error">{{ old('message') }}</textarea>
                @error('message') <p id="message-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                Send Message
            </button>
        </form>

        <div class="space-y-6">
            <div>
                <h2 class="font-semibold text-dark-text mb-2">Office</h2>
                <p class="text-muted text-sm">Nairobi, Kenya</p>
            </div>
            <div>
                <h2 class="font-semibold text-dark-text mb-2">Phone</h2>
                <a href="tel:+254700000000" class="text-accent hover:underline text-sm">+254 700 000 000</a>
            </div>
            <div>
                <h2 class="font-semibold text-dark-text mb-2">Email</h2>
                <a href="mailto:info@waterliftenergy.co.ke" class="text-accent hover:underline text-sm">info@waterliftenergy.co.ke</a>
            </div>
            <div>
                <h2 class="font-semibold text-dark-text mb-2">Track Your Order</h2>
                <a href="{{ route('orders.track') }}" class="text-accent hover:underline text-sm">Track order by reference number →</a>
            </div>
        </div>
    </div>
</div>
@endsection
