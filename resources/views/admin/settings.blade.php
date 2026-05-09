@extends('layouts.admin')
@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="max-w-2xl" x-data="{ tab: @js(session('active_tab', $errors->has('current_password') || $errors->has('password') ? 'password' : ($errors->has('footer_email') || $errors->has('footer_phone') ? 'site' : 'profile'))) }">

    {{-- Tab bar --}}
    <div class="flex gap-1 mb-6 bg-white border border-border rounded-lg p-1 w-fit">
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

                <div class="pt-2">
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                        Save Site Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>{{-- end x-data --}}
@endsection
