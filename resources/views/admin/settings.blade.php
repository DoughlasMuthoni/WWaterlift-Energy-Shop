@extends('layouts.admin')
@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="max-w-2xl" x-data="{ tab: @js(session('active_tab', $errors->has('current_password') || $errors->has('password') ? 'password' : ($errors->has('footer_email') || $errors->has('footer_phone') ? 'site' : 'profile'))) }">

    {{-- Tab bar --}}
    <div class="flex flex-wrap gap-1 mb-6 bg-white border border-border rounded-lg p-1 w-fit">
        <button @click="tab = 'profile'"
                :class="tab === 'profile' ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-dark-text'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-colors">
            My Profile
        </button>
        <button @click="tab = 'password'"
                :class="tab === 'password' ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-dark-text'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-colors">
            Change Password
        </button>
        <button @click="tab = 'site'"
                :class="tab === 'site' ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-dark-text'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-colors">
            Site Settings
        </button>
        <button @click="tab = 'social'"
                :class="tab === 'social' ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-dark-text'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-colors">
            Social Media
        </button>
        <button @click="tab = 'promo'"
                :class="tab === 'promo' ? 'bg-brand text-white shadow-sm' : 'text-muted hover:text-dark-text'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-colors">
            Promotions
        </button>
    </div>

    {{-- Profile Tab --}}
    <div x-show="tab === 'profile'" x-cloak>
        <div class="bg-white border border-border rounded-xl p-6">
            <h2 class="text-base font-semibold text-dark-text mb-5">Account Information</h2>

            <form action="{{ route('admin.settings.profile') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-dark-text mb-1">Full Name</label>
                        <input id="name" name="name" type="text"
                               value="{{ old('name', $user->name) }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               required>
                        @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-dark-text mb-1">Phone Number</label>
                        <input id="phone" name="phone" type="tel"
                               value="{{ old('phone', $user->phone) }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               placeholder="+254 700 000 000">
                        @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-dark-text mb-1">Email Address</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           required>
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-brand">
                        Save Profile
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-4 bg-surface border border-border rounded-xl p-5">
            <p class="text-xs font-semibold text-muted uppercase tracking-wide mb-3">Account Details</p>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-muted">Role</dt>
                    <dd class="font-medium text-dark-text">{{ $user->is_admin ? 'Administrator' : 'Customer' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Member since</dt>
                    <dd class="font-medium text-dark-text">{{ $user->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Password Tab --}}
    <div x-show="tab === 'password'" x-cloak>
        <div class="bg-white border border-border rounded-xl p-6">
            <h2 class="text-base font-semibold text-dark-text mb-1">Change Password</h2>
            <p class="text-sm text-muted mb-5">Choose a strong password of at least 8 characters.</p>

            <form action="{{ route('admin.settings.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-dark-text mb-1">Current Password</label>
                    <input id="current_password" name="current_password" type="password"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           autocomplete="current-password" required>
                    @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-dark-text mb-1">New Password</label>
                    <input id="password" name="password" type="password"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           autocomplete="new-password" required>
                    @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-dark-text mb-1">Confirm New Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           autocomplete="new-password" required>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-brand">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Site Settings Tab --}}
    <div x-show="tab === 'site'" x-cloak>
        <div class="bg-white border border-border rounded-xl p-6">
            <h2 class="text-base font-semibold text-dark-text mb-1">Site Settings</h2>
            <p class="text-sm text-muted mb-5">These values appear on the website footer and contact page.</p>

            <form action="{{ route('admin.settings.site') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="footer_address" class="block text-sm font-medium text-dark-text mb-1">Office Address</label>
                    <input id="footer_address" name="footer_address" type="text"
                           value="{{ old('footer_address', $site['footer_address'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="e.g. Westlands, Nairobi, Kenya">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="footer_phone" class="block text-sm font-medium text-dark-text mb-1">Phone Number</label>
                        <input id="footer_phone" name="footer_phone" type="text"
                               value="{{ old('footer_phone', $site['footer_phone'] ?? '') }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               placeholder="+254 700 000 000">
                    </div>
                    <div>
                        <label for="footer_email" class="block text-sm font-medium text-dark-text mb-1">Contact Email</label>
                        <input id="footer_email" name="footer_email" type="email"
                               value="{{ old('footer_email', $site['footer_email'] ?? '') }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               placeholder="info@waterliftenergy.co.ke">
                    </div>
                </div>

                <div>
                    <label for="footer_tagline" class="block text-sm font-medium text-dark-text mb-1">Footer Tagline</label>
                    <input id="footer_tagline" name="footer_tagline" type="text"
                           value="{{ old('footer_tagline', $site['footer_tagline'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="Your trusted supplier of water and energy solutions in Kenya.">
                    <p class="text-xs text-muted mt-1">Short sentence shown under the logo in the footer.</p>
                </div>

                <div>
                    <label for="whatsapp_number" class="block text-sm font-medium text-dark-text mb-1">WhatsApp Number</label>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-muted bg-surface border border-border rounded-lg px-3 py-2.5 flex-shrink-0">+</span>
                        <input id="whatsapp_number" name="whatsapp_number" type="text"
                               value="{{ old('whatsapp_number', $site['whatsapp_number'] ?? '') }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               placeholder="254700000000">
                    </div>
                    <p class="text-xs text-muted mt-1">Digits only, including country code. E.g. <code class="bg-surface px-1 rounded">254712345678</code> for +254 712 345 678.</p>
                    @error('whatsapp_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact_hours" class="block text-sm font-medium text-dark-text mb-1">Working Hours</label>
                    <input id="contact_hours" name="contact_hours" type="text"
                           value="{{ old('contact_hours', $site['contact_hours'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="Mon – Fri: 8:00 AM – 5:00 PM">
                    <p class="text-xs text-muted mt-1">Shown on the Contact page.</p>
                </div>

                <div>
                    <label for="contact_maps_embed" class="block text-sm font-medium text-dark-text mb-1">Google Maps Embed URL</label>
                    <input id="contact_maps_embed" name="contact_maps_embed" type="url"
                           value="{{ old('contact_maps_embed', $site['contact_maps_embed'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="https://www.google.com/maps/embed?pb=...">
                    <p class="text-xs text-muted mt-1">
                        Google Maps → <strong>Share</strong> → <strong>Embed a map</strong> tab → copy only the URL from <code class="bg-surface px-1 rounded">src="..."</code>.
                        Must start with <code class="bg-surface px-1 rounded">https://www.google.com/maps/embed?pb=</code>
                    </p>
                    @error('contact_maps_embed')
                    <p class="text-red-500 text-xs mt-1">{{ $message }} — Make sure you copied the embed URL (Share → Embed a map), not a regular Maps link.</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                        Save Site Settings
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- Social Media Tab --}}
    <div x-show="tab === 'social'" x-cloak>
        <div class="bg-white border border-border rounded-xl p-6">
            <h2 class="text-base font-semibold text-dark-text mb-1">Social Media Links</h2>
            <p class="text-sm text-muted mb-5">These links appear as icons in the website footer. Leave blank to use a placeholder.</p>

            <form action="{{ route('admin.settings.social') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                {{-- Facebook --}}
                <div>
                    <label for="social_facebook" class="block text-sm font-medium text-dark-text mb-1">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background:#1877F2">
                                <svg class="w-3 h-3 fill-white" viewBox="0 0 24 24"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.886v2.267h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
                            </span>
                            Facebook
                        </span>
                    </label>
                    <input id="social_facebook" name="social_facebook" type="url"
                           value="{{ old('social_facebook', $site['social_facebook'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="https://facebook.com/yourpage">
                </div>

                {{-- Instagram --}}
                <div>
                    <label for="social_instagram" class="block text-sm font-medium text-dark-text mb-1">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background:#E1306C">
                                <svg class="w-3 h-3 fill-white" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </span>
                            Instagram
                        </span>
                    </label>
                    <input id="social_instagram" name="social_instagram" type="url"
                           value="{{ old('social_instagram', $site['social_instagram'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="https://instagram.com/yourhandle">
                </div>

                {{-- TikTok --}}
                <div>
                    <label for="social_tiktok" class="block text-sm font-medium text-dark-text mb-1">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background:#EE1D52">
                                <svg class="w-3 h-3 fill-white" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.28 8.28 0 004.84 1.54V6.77a4.85 4.85 0 01-1.07-.08z"/></svg>
                            </span>
                            TikTok
                        </span>
                    </label>
                    <input id="social_tiktok" name="social_tiktok" type="url"
                           value="{{ old('social_tiktok', $site['social_tiktok'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="https://tiktok.com/@yourhandle">
                </div>

                {{-- LinkedIn --}}
                <div>
                    <label for="social_linkedin" class="block text-sm font-medium text-dark-text mb-1">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background:#0A66C2">
                                <svg class="w-3 h-3 fill-white" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </span>
                            LinkedIn
                        </span>
                    </label>
                    <input id="social_linkedin" name="social_linkedin" type="url"
                           value="{{ old('social_linkedin', $site['social_linkedin'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="https://linkedin.com/company/yourcompany">
                </div>

                {{-- X (Twitter) --}}
                <div>
                    <label for="social_x" class="block text-sm font-medium text-dark-text mb-1">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background:#000000">
                                <svg class="w-3 h-3 fill-white" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </span>
                            X (Twitter)
                        </span>
                    </label>
                    <input id="social_x" name="social_x" type="url"
                           value="{{ old('social_x', $site['social_x'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="https://x.com/yourhandle">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                        Save Social Links
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Promotions Tab --}}
    <div x-show="tab === 'promo'" x-cloak>
        <div class="bg-white border border-border rounded-xl p-6">
            <h2 class="text-base font-semibold text-dark-text mb-1">Homepage Promotional Banner</h2>
            <p class="text-sm text-muted mb-5">Displays a dismissible banner bar below the hero section on the homepage.</p>

            <form action="{{ route('admin.settings.promo') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-3">
                    <input type="hidden" name="promo_banner_enabled" value="0">
                    <input id="promo_banner_enabled" name="promo_banner_enabled" type="checkbox" value="1"
                           {{ $site['promo_banner_enabled'] ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-border text-brand focus:ring-brand">
                    <label for="promo_banner_enabled" class="text-sm font-medium text-dark-text">Enable banner</label>
                </div>

                <div>
                    <label for="promo_banner_text" class="block text-sm font-medium text-dark-text mb-1">Banner Text</label>
                    <input id="promo_banner_text" name="promo_banner_text" type="text"
                           value="{{ old('promo_banner_text', $site['promo_banner_text'] ?? '') }}"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                           placeholder="e.g. Free delivery on orders above KES 50,000 this week!">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="promo_banner_bg" class="block text-sm font-medium text-dark-text mb-1">Background Colour</label>
                        <div class="flex items-center gap-2">
                            <input id="promo_banner_bg" name="promo_banner_bg" type="color"
                                   value="{{ old('promo_banner_bg', $site['promo_banner_bg'] ?? '#ee7f23') }}"
                                   class="w-10 h-10 rounded border border-border cursor-pointer">
                            <span class="text-xs text-muted">Default: orange (#ee7f23)</span>
                        </div>
                    </div>
                    <div>
                        <label for="promo_banner_expires_at" class="block text-sm font-medium text-dark-text mb-1">Expiry Date/Time</label>
                        <input id="promo_banner_expires_at" name="promo_banner_expires_at" type="datetime-local"
                               value="{{ old('promo_banner_expires_at', $site['promo_banner_expires_at'] ?? '') }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                        <p class="text-xs text-muted mt-1">Leave empty to never expire.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="promo_banner_link" class="block text-sm font-medium text-dark-text mb-1">CTA Link (optional)</label>
                        <input id="promo_banner_link" name="promo_banner_link" type="url"
                               value="{{ old('promo_banner_link', $site['promo_banner_link'] ?? '') }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               placeholder="https://...">
                    </div>
                    <div>
                        <label for="promo_banner_link_label" class="block text-sm font-medium text-dark-text mb-1">CTA Button Label</label>
                        <input id="promo_banner_link_label" name="promo_banner_link_label" type="text"
                               value="{{ old('promo_banner_link_label', $site['promo_banner_link_label'] ?? '') }}"
                               class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               placeholder="e.g. Shop Now">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                        Save Promotions
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>{{-- end x-data --}}
@endsection
