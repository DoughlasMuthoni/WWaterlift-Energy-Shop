@extends('layouts.app')
@section('title', 'Forgot Password | Waterlift Energy')

@section('content')
<div class="min-h-[70vh] flex flex-col items-center justify-center py-12 px-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-dark-text">Forgot your password?</h1>
            <p class="text-muted text-sm mt-1">Enter your email and we'll send you a reset link</p>
        </div>

        <div class="bg-white border border-border rounded-2xl shadow-sm px-8 py-8">

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-dark-text mb-1">Email address</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email') }}"
                           required autofocus
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand @error('email') border-red-400 @enderror">
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-brand">
                    Send Reset Link
                </button>
            </form>

            <p class="text-center text-sm text-muted mt-6">
                Remember your password?
                <a href="{{ route('login') }}" class="text-brand font-semibold hover:underline">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
