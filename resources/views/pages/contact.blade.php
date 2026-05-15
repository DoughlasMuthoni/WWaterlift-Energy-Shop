@extends('layouts.app')

@section('title', 'Contact Us | Waterlift Energy Limited')
@section('meta_description', 'Get in touch with Waterlift Energy Limited. Nairobi-based supplier of water and energy solutions across Kenya.')

@section('content')

{{-- Hero --}}
<div class="relative bg-brand overflow-hidden">
    {{-- Decorative circles --}}
    <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/5"></div>
    <div class="absolute bottom-0 left-0 w-40 h-40 rounded-full bg-accent/20"></div>
    <div class="absolute top-8 left-1/3 w-20 h-20 rounded-full bg-white/5"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <p class="text-accent text-xs font-bold uppercase tracking-widest mb-3">Get In Touch</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight mb-4">
            Let's Talk Water &<br class="hidden sm:block"> Energy Solutions
        </h1>
        <p class="text-white/70 text-base max-w-lg">
            Whether you need a quote, have a technical question, or want to discuss an installation — our team is ready to help.
        </p>
    </div>
</div>

{{-- Contact cards --}}
<div class="bg-surface border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Phone --}}
            @if(!empty($site['footer_phone']))
            <a href="tel:{{ preg_replace('/\s+/', '', $site['footer_phone']) }}"
               class="group bg-white border border-border rounded-xl p-4 flex flex-col items-center text-center hover:border-brand hover:shadow-md transition-all">
                <div class="w-11 h-11 rounded-full bg-brand/10 flex items-center justify-center mb-3 group-hover:bg-brand group-hover:text-white transition-colors">
                    <svg class="w-5 h-5 text-brand group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <p class="text-xs text-muted font-medium uppercase tracking-wide mb-1">Call Us</p>
                <p class="text-sm font-semibold text-dark-text group-hover:text-brand transition-colors">{{ $site['footer_phone'] }}</p>
            </a>
            @endif

            {{-- Email --}}
            @if(!empty($site['footer_email']))
            <a href="mailto:{{ $site['footer_email'] }}"
               class="group bg-white border border-border rounded-xl p-4 flex flex-col items-center text-center hover:border-brand hover:shadow-md transition-all">
                <div class="w-11 h-11 rounded-full bg-accent/10 flex items-center justify-center mb-3 group-hover:bg-accent group-hover:text-white transition-colors">
                    <svg class="w-5 h-5 text-accent group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-xs text-muted font-medium uppercase tracking-wide mb-1">Email Us</p>
                <p class="text-sm font-semibold text-dark-text group-hover:text-accent transition-colors break-all">{{ $site['footer_email'] }}</p>
            </a>
            @endif

            {{-- Location --}}
            @if(!empty($site['footer_address']))
            <div class="bg-white border border-border rounded-xl p-4 flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-full bg-success/10 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-xs text-muted font-medium uppercase tracking-wide mb-1">Location</p>
                <p class="text-sm font-semibold text-dark-text">{{ $site['footer_address'] }}</p>
            </div>
            @endif

            {{-- Hours --}}
            <div class="bg-white border border-border rounded-xl p-4 flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-full bg-brand/10 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs text-muted font-medium uppercase tracking-wide mb-1">Working Hours</p>
                <p class="text-sm font-semibold text-dark-text">
                    {{ !empty($site['contact_hours']) ? $site['contact_hours'] : 'Mon–Sat, 8am–6pm' }}
                </p>
            </div>

        </div>
    </div>
</div>

{{-- Main content --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

        {{-- Left: Form --}}
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl border border-border p-6 sm:p-8 shadow-sm">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-dark-text">Send Us a Message</h2>
                    <p class="text-sm text-muted mt-1">We respond within one business day.</p>
                </div>

                @if(session('success'))
                <div class="bg-success/10 border border-success/30 rounded-xl p-5 mb-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-success flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-success text-sm">Message sent!</p>
                        <p class="text-xs text-muted mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-dark-text mb-1">Full Name *</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                   placeholder="Jane Doe"
                                   class="w-full border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand transition-shadow"
                                   aria-describedby="name-error">
                            @error('name') <p id="name-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-dark-text mb-1">Phone Number</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                                   placeholder="+254 7XX XXX XXX"
                                   class="w-full border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand transition-shadow">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-dark-text mb-1">Email Address *</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               placeholder="you@example.com"
                               class="w-full border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand transition-shadow"
                               aria-describedby="email-error">
                        @error('email') <p id="email-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-dark-text mb-1">What's this about?</label>
                        <select id="subject" name="subject"
                                class="w-full border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand transition-shadow bg-white">
                            <option value="">Select a topic…</option>
                            <option value="Product Enquiry" {{ old('subject') === 'Product Enquiry' ? 'selected' : '' }}>Product Enquiry</option>
                            <option value="Quote Request" {{ old('subject') === 'Quote Request' ? 'selected' : '' }}>Quote Request</option>
                            <option value="Installation" {{ old('subject') === 'Installation' ? 'selected' : '' }}>Installation Service</option>
                            <option value="Order Support" {{ old('subject') === 'Order Support' ? 'selected' : '' }}>Order Support</option>
                            <option value="Technical Support" {{ old('subject') === 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                            <option value="Other" {{ old('subject') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-dark-text mb-1">Your Message *</label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="Tell us how we can help…"
                                  class="w-full border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none transition-shadow"
                                  aria-describedby="message-error">{{ old('message') }}</textarea>
                        @error('message') <p id="message-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3.5 rounded-xl transition-colors focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 flex items-center justify-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Send Message
                    </button>
                </form>
            </div>
        </div>

        {{-- Right: Info + Map --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- What happens next --}}
            <div class="bg-white rounded-2xl border border-border p-6 shadow-sm">
                <h2 class="font-bold text-dark-text mb-5">What Happens Next?</h2>
                <div class="space-y-5">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center">1</div>
                        <div>
                            <p class="text-sm font-semibold text-dark-text">We receive your message</p>
                            <p class="text-xs text-muted mt-0.5">Submissions are reviewed by our team during business hours.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center">2</div>
                        <div>
                            <p class="text-sm font-semibold text-dark-text">We get back to you</p>
                            <p class="text-xs text-muted mt-0.5">Expect a reply within one business day via email or phone.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-accent text-white text-xs font-bold flex items-center justify-center">3</div>
                        <div>
                            <p class="text-sm font-semibold text-dark-text">We find the right solution</p>
                            <p class="text-xs text-muted mt-0.5">Our team recommends the best product or service for your needs.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- WhatsApp CTA --}}
            @php $waNumber = \App\Helpers\SiteSetting::get('whatsapp_number', '254700000000'); @endphp
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Hello, I\'d like to enquire about your products.') }}"
               target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-4 bg-[#00A651] hover:bg-[#008f45] rounded-2xl p-5 transition-colors group">
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 fill-white" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-sm">Chat on WhatsApp</p>
                    <p class="text-white/80 text-xs mt-0.5">Get a faster response — chat with us directly</p>
                </div>
                <svg class="w-5 h-5 text-white/60 ml-auto group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- Track order --}}
            <a href="{{ route('orders.track') }}"
               class="flex items-center gap-4 bg-white border border-border rounded-2xl p-5 hover:border-brand hover:shadow-md transition-all group">
                <div class="w-12 h-12 rounded-full bg-brand/10 flex items-center justify-center flex-shrink-0 group-hover:bg-brand transition-colors">
                    <svg class="w-5 h-5 text-brand group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-dark-text group-hover:text-brand transition-colors">Track Your Order</p>
                    <p class="text-xs text-muted mt-0.5">Enter your order reference to check status</p>
                </div>
                <svg class="w-5 h-5 text-muted ml-auto group-hover:translate-x-1 group-hover:text-brand transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- Map --}}
            @if(!empty($site['contact_maps_embed']))
            <div class="rounded-2xl overflow-hidden border border-border shadow-sm">
                <iframe src="{{ $site['contact_maps_embed'] }}"
                        width="100%" height="220" style="border:0;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Office location">
                </iframe>
            </div>
            @endif

        </div>
    </div>
</div>

@endsection
