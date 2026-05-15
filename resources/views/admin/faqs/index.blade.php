@extends('layouts.admin')
@section('title', 'FAQs')
@section('page-title', 'FAQ Management')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Add new FAQ --}}
    <div class="bg-white border border-border rounded-xl p-6">
        <h2 class="text-base font-semibold text-dark-text mb-5">Add New FAQ</h2>
        <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Question <span class="text-red-500">*</span></label>
                <input type="text" name="question" value="{{ old('question') }}"
                       class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                       placeholder="e.g. Where is Waterlift Energy based?" required>
                @error('question')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Answer <span class="text-red-500">*</span></label>
                <textarea name="answer" rows="4"
                          class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                          placeholder="Provide a clear, helpful answer..." required>{{ old('answer') }}</textarea>
                @error('answer')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                    <p class="text-xs text-muted mt-1">Lower number = shown first.</p>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-border text-brand focus:ring-brand">
                        <span class="text-sm font-medium text-dark-text">Active (show on site)</span>
                    </label>
                </div>
            </div>
            <div>
                <button type="submit"
                        class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                    Add FAQ
                </button>
            </div>
        </form>
    </div>

    {{-- Existing FAQs --}}
    <div class="bg-white border border-border rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between">
            <h2 class="text-base font-semibold text-dark-text">Existing FAQs ({{ $faqs->count() }})</h2>
            <p class="text-xs text-muted">Displayed in sort order on the homepage.</p>
        </div>

        @if($faqs->isEmpty())
        <div class="px-6 py-10 text-center text-muted text-sm">
            No FAQs yet. Add your first FAQ above.
        </div>
        @else
        <div class="divide-y divide-border">
            @foreach($faqs as $faq)
            <div x-data="{ editing: false }" class="px-6 py-4">

                {{-- Display view --}}
                <div x-show="!editing">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold bg-surface text-muted px-2 py-0.5 rounded">#{{ $faq->sort_order }}</span>
                                @if(!$faq->is_active)
                                <span class="text-xs font-semibold bg-yellow-50 text-yellow-700 px-2 py-0.5 rounded">Hidden</span>
                                @endif
                            </div>
                            <p class="font-semibold text-sm text-dark-text">{{ $faq->question }}</p>
                            <p class="text-sm text-muted mt-1 leading-relaxed">{{ Str::limit($faq->answer, 140) }}</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" @click="editing = true"
                                    class="text-xs text-brand hover:underline font-medium">Edit</button>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST"
                                  onsubmit="return confirm('Delete this FAQ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline font-medium">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Edit form --}}
                <div x-show="editing" x-cloak>
                    <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="space-y-3">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-xs font-medium text-dark-text mb-1">Question</label>
                            <input type="text" name="question" value="{{ $faq->question }}"
                                   class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-dark-text mb-1">Answer</label>
                            <textarea name="answer" rows="4"
                                      class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required>{{ $faq->answer }}</textarea>
                        </div>
                        <div class="flex items-center gap-4">
                            <div>
                                <label class="block text-xs font-medium text-dark-text mb-1">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ $faq->sort_order }}" min="0"
                                       class="w-24 border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                            </div>
                            <div class="flex items-end pb-1">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $faq->is_active ? 'checked' : '' }}
                                           class="w-4 h-4 rounded border-border text-brand focus:ring-brand">
                                    <span class="text-sm font-medium text-dark-text">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="submit"
                                    class="bg-brand hover:bg-brand-dark text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                                Save Changes
                            </button>
                            <button type="button" @click="editing = false"
                                    class="text-xs text-muted hover:text-dark-text font-medium">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection
