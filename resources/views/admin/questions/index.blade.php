@extends('layouts.admin')
@section('title', 'Product Q&A')
@section('page-title', 'Product Q&A')

@section('content')
<div class="bg-white rounded-xl border border-border overflow-hidden">
    <div class="px-5 py-4 border-b border-border">
        <p class="text-sm text-muted">{{ $questions->total() }} {{ Str::plural('question', $questions->total()) }}</p>
    </div>

    @if($questions->isEmpty())
    <div class="py-16 text-center text-muted">
        <svg class="w-10 h-10 mx-auto mb-3 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm">No questions yet.</p>
    </div>
    @else
    <div class="divide-y divide-border">
        @foreach($questions as $question)
        <div class="p-5">
            <div class="flex items-start justify-between gap-4 mb-3">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="text-xs font-medium text-muted">{{ $question->product->name }}</span>
                        @if($question->is_approved)
                        <span class="text-[10px] font-bold text-white bg-success px-1.5 py-0.5 rounded-full">Approved</span>
                        @else
                        <span class="text-[10px] font-bold text-white bg-muted px-1.5 py-0.5 rounded-full">Pending</span>
                        @endif
                        @if($question->is_answered)
                        <span class="text-[10px] font-bold text-white bg-brand px-1.5 py-0.5 rounded-full">Answered</span>
                        @endif
                    </div>
                    <p class="font-semibold text-dark-text text-sm">{{ $question->question }}</p>
                    <p class="text-xs text-muted mt-0.5">from {{ $question->customer_name }} &bull; {{ $question->created_at->format('d M Y') }}</p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('admin.questions.approve', $question) }}">
                        @csrf @method('PATCH')
                        <button class="text-xs font-medium px-3 py-1.5 rounded-lg border border-border hover:bg-surface transition-colors {{ $question->is_approved ? 'text-success border-success/30' : 'text-muted' }}">
                            {{ $question->is_approved ? 'Unapprove' : 'Approve' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.questions.destroy', $question) }}"
                          onsubmit="return confirm('Delete this question?')">
                        @csrf @method('DELETE')
                        <button class="text-xs font-medium text-red-500 hover:text-red-700 px-2 py-1.5">Delete</button>
                    </form>
                </div>
            </div>

            {{-- Answer form --}}
            <form method="POST" action="{{ route('admin.questions.answer', $question) }}" class="mt-3">
                @csrf @method('PATCH')
                <label class="block text-xs font-medium text-dark-text mb-1">
                    {{ $question->is_answered ? 'Edit Answer' : 'Write Answer' }}
                </label>
                <textarea name="answer" rows="2"
                          class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none"
                          placeholder="Type your answer here...">{{ $question->answer }}</textarea>
                @error('answer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <button type="submit"
                        class="mt-2 bg-brand hover:bg-brand-dark text-white text-xs font-semibold px-4 py-1.5 rounded-lg transition-colors">
                    {{ $question->is_answered ? 'Update Answer' : 'Save Answer' }}
                </button>
            </form>
        </div>
        @endforeach
    </div>

    @if($questions->hasPages())
    <div class="px-5 py-4 border-t border-border">
        {{ $questions->links() }}
    </div>
    @endif
    @endif
</div>
@endsection
