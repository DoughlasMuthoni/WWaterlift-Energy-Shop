@extends('layouts.app')
@section('title', 'My Profile | Waterlift Energy')

@section('content')
<div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('account.dashboard') }}" class="text-muted hover:text-brand text-sm">My Account</a>
        <span class="text-border">/</span>
        <h1 class="text-xl font-bold text-dark-text">My Profile</h1>
    </div>

    @if(session('success'))
    <div class="bg-success/10 border border-success/30 text-success font-medium px-4 py-3 rounded-lg mb-5" role="alert">
        {{ session('success') }}
    </div>
    @endif

    @if(session('status') === 'password-updated')
    <div class="bg-success/10 border border-success/30 text-success font-medium px-4 py-3 rounded-lg mb-5" role="alert">
        Password updated successfully.
    </div>
    @endif

    {{-- Profile & Address --}}
    <form action="{{ route('account.profile.update') }}" method="POST"
          class="bg-white border border-border rounded-xl p-6 space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="block text-sm font-medium text-dark-text mb-1">Full Name</label>
            <input id="name" name="name" type="text"
                   value="{{ old('name', auth()->user()->name) }}"
                   class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                   required aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}">
            @error('name')
            <p id="name-error" class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-dark-text mb-1">Phone Number</label>
            <input id="phone" name="phone" type="tel"
                   value="{{ old('phone', auth()->user()->phone) }}"
                   class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                   placeholder="+254...">
        </div>

        <hr class="border-border">
        <p class="text-xs text-muted font-semibold uppercase tracking-wide">Default Delivery Address</p>

        <div>
            <label for="address" class="block text-sm font-medium text-dark-text mb-1">Street / Building</label>
            <input id="address" name="address" type="text"
                   value="{{ old('address', auth()->user()->shipping_address['address'] ?? '') }}"
                   class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>

        <div>
            <label for="county" class="block text-sm font-medium text-dark-text mb-1">County</label>
            <input id="county" name="county" type="text"
                   value="{{ old('county', auth()->user()->shipping_address['county'] ?? '') }}"
                   class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                   placeholder="e.g. Nairobi">
        </div>

        <button type="submit"
                class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-brand">
            Save Changes
        </button>
    </form>

    {{-- Change Password --}}
    <div x-data="{ open: {{ $errors->hasAny(['current_password','password']) ? 'true' : 'false' }} }"
         class="mt-4 bg-white border border-border rounded-xl overflow-hidden">
        <button type="button" @click="open = !open"
                class="w-full flex items-center justify-between px-6 py-4 text-sm font-semibold text-dark-text hover:bg-surface transition-colors focus-visible:ring-2 focus-visible:ring-brand rounded-xl">
            <span>Change Password</span>
            <svg class="w-4 h-4 text-muted transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open" x-cloak class="border-t border-border px-6 pb-6 pt-5">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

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

                <button type="submit"
                        class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-brand">
                    Update Password
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
