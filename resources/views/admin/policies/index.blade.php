@extends('layouts.admin')
@section('title', 'Policy Pages')
@section('page-title', 'Policy Pages')

@section('content')
<div class="max-w-3xl">

    <p class="text-sm text-muted mb-6">
        Edit the content for each policy page. Use <strong>Markdown</strong> for formatting:
        <code class="bg-surface px-1 rounded text-xs">## Heading</code>,
        <code class="bg-surface px-1 rounded text-xs">**bold**</code>,
        <code class="bg-surface px-1 rounded text-xs">- list item</code>.
        Changes are saved per policy and go live immediately.
    </p>

    {{-- Shipping Policy --}}
    <div x-data="{ open: true }" class="bg-white border border-border rounded-xl overflow-hidden mb-4">
        <button type="button" @click="open = !open"
                class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-surface transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1.414 9.172A2 2 0 008.4 19h7.2a2 2 0 001.984-1.828L19 8M10 12h4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm text-dark-text">Shipping Policy</p>
                    <p class="text-xs text-muted">
                        <a href="{{ route('shipping-policy') }}" target="_blank"
                           class="hover:text-brand hover:underline" @click.stop>
                            /shipping-policy →
                        </a>
                    </p>
                </div>
            </div>
            <svg class="w-4 h-4 text-muted transition-transform" :class="open ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open" x-cloak class="border-t border-border px-6 py-5">
            <form action="{{ route('admin.policies.update', 'shipping_policy_content') }}"
                  method="POST">
                @csrf @method('PUT')
                <textarea name="content" rows="16"
                          class="w-full border border-border rounded-lg px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand resize-y"
                          placeholder="Write your Shipping Policy in Markdown...">{{ old('content', $site['shipping_policy_content'] ?? '') }}</textarea>
                <div class="flex items-center justify-between mt-3">
                    <p class="text-xs text-muted">Supports Markdown. Leave blank to show the default built-in content.</p>
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-5 py-2 rounded-lg transition-colors flex-shrink-0">
                        Save Shipping Policy
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Refund Policy --}}
    <div x-data="{ open: false }" class="bg-white border border-border rounded-xl overflow-hidden mb-4">
        <button type="button" @click="open = !open"
                class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-surface transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm text-dark-text">Refund Policy</p>
                    <p class="text-xs text-muted">
                        <a href="{{ route('refund-policy') }}" target="_blank"
                           class="hover:text-brand hover:underline" @click.stop>
                            /refund-policy →
                        </a>
                    </p>
                </div>
            </div>
            <svg class="w-4 h-4 text-muted transition-transform" :class="open ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open" x-cloak class="border-t border-border px-6 py-5">
            <form action="{{ route('admin.policies.update', 'refund_policy_content') }}"
                  method="POST">
                @csrf @method('PUT')
                <textarea name="content" rows="16"
                          class="w-full border border-border rounded-lg px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand resize-y"
                          placeholder="Write your Refund Policy in Markdown...">{{ old('content', $site['refund_policy_content'] ?? '') }}</textarea>
                <div class="flex items-center justify-between mt-3">
                    <p class="text-xs text-muted">Supports Markdown. Leave blank to show the default built-in content.</p>
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-5 py-2 rounded-lg transition-colors flex-shrink-0">
                        Save Refund Policy
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Return Policy --}}
    <div x-data="{ open: false }" class="bg-white border border-border rounded-xl overflow-hidden mb-4">
        <button type="button" @click="open = !open"
                class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-surface transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 2 2 2-2 2 2 2-2 4 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm text-dark-text">Return Policy</p>
                    <p class="text-xs text-muted">
                        <a href="{{ route('return-policy') }}" target="_blank"
                           class="hover:text-brand hover:underline" @click.stop>
                            /return-policy →
                        </a>
                    </p>
                </div>
            </div>
            <svg class="w-4 h-4 text-muted transition-transform" :class="open ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open" x-cloak class="border-t border-border px-6 py-5">
            <form action="{{ route('admin.policies.update', 'return_policy_content') }}"
                  method="POST">
                @csrf @method('PUT')
                <textarea name="content" rows="16"
                          class="w-full border border-border rounded-lg px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand resize-y"
                          placeholder="Write your Return Policy in Markdown...">{{ old('content', $site['return_policy_content'] ?? '') }}</textarea>
                <div class="flex items-center justify-between mt-3">
                    <p class="text-xs text-muted">Supports Markdown. Leave blank to show the default built-in content.</p>
                    <button type="submit"
                            class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-5 py-2 rounded-lg transition-colors flex-shrink-0">
                        Save Return Policy
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
