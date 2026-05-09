@extends('layouts.admin')
@section('title', 'Contact Submissions')
@section('page-title', 'Contact Submissions')

@section('content')

<div class="bg-white rounded-xl border border-border overflow-hidden">
    <div class="px-5 py-4 border-b border-border flex items-center justify-between">
        <h2 class="font-semibold text-dark-text">Submissions</h2>
        <span class="text-xs text-muted">{{ $contacts->total() }} total</span>
    </div>
    <div class="divide-y divide-border">
        @forelse($contacts as $contact)
        <div class="p-5 {{ !$contact->is_read ? 'bg-accent/5' : '' }}">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-1">
                        @if(!$contact->is_read)
                        <span class="w-2 h-2 bg-accent rounded-full flex-shrink-0"></span>
                        @endif
                        <p class="font-semibold text-dark-text text-sm">{{ $contact->name }}</p>
                        <span class="text-xs text-muted">{{ $contact->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <p class="text-xs text-muted mb-2">
                        <a href="mailto:{{ $contact->email }}" class="hover:text-brand">{{ $contact->email }}</a>
                        @if($contact->phone) · {{ $contact->phone }} @endif
                        @if($contact->subject) · <span class="text-dark-text">{{ $contact->subject }}</span> @endif
                    </p>
                    <p class="text-sm text-dark-text">{{ $contact->message }}</p>
                </div>
                <form method="POST" action="{{ route('admin.contacts.read', $contact) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs text-muted hover:text-brand flex-shrink-0">
                        {{ $contact->is_read ? 'Mark unread' : 'Mark read' }}
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-5 py-10 text-center text-muted">No contact submissions yet.</div>
        @endforelse
    </div>
</div>

<div class="mt-4">{{ $contacts->links() }}</div>

@endsection
