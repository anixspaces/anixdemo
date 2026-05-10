@extends('layouts.admin')
@section('title', 'Message from ' . $contact->name)

@section('header-actions')
    <a href="{{ route('admin.contacts.index') }}" class="text-sm text-ink-muted hover:text-ink flex items-center gap-1 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Back
    </a>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6 max-w-5xl">

    {{-- Message body --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="font-semibold text-ink text-lg">{{ $contact->subject }}</h2>
                    <p class="text-sm text-ink-muted mt-1">
                        From <span class="font-medium text-ink">{{ $contact->name }}</span>
                        — <a href="mailto:{{ $contact->email }}" class="text-brand-600 hover:underline">{{ $contact->email }}</a>
                        @if($contact->phone)
                            · <a href="tel:{{ $contact->phone }}" class="text-ink-muted hover:text-ink">{{ $contact->phone }}</a>
                        @endif
                    </p>
                    <p class="text-xs text-ink-muted mt-1">{{ $contact->created_at->format('l, d F Y \a\t g:i A') }}</p>
                </div>
                <span class="inline-flex items-center text-xs px-3 py-1.5 rounded-full font-medium shrink-0
                    {{ $contact->status === 'unread'  ? 'bg-brand-100 text-brand-700'  : '' }}
                    {{ $contact->status === 'read'    ? 'bg-blue-100 text-blue-700'    : '' }}
                    {{ $contact->status === 'replied' ? 'bg-green-100 text-green-700'  : '' }}">
                    {{ ucfirst($contact->status) }}
                </span>
            </div>

            <div class="bg-gray-50 rounded-xl p-5 text-sm text-ink leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</div>
        </div>

        {{-- Quick Reply Link --}}
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
           class="flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-medium py-3 px-6 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
            Reply via Email
        </a>
    </div>

    {{-- Sidebar actions --}}
    <div class="space-y-5">
        {{-- Update status --}}
        <div class="bg-white rounded-xl shadow-soft p-5">
            <h3 class="font-semibold text-ink mb-4">Update Status</h3>
            <form method="POST" action="{{ route('admin.contacts.update', $contact) }}">
                @csrf @method('PATCH')
                <div class="space-y-3 mb-4">
                    @foreach(['unread' => 'Unread', 'read' => 'Read', 'replied' => 'Replied'] as $val => $label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="{{ $val }}" class="accent-brand-600"
                                   {{ $contact->status === $val ? 'checked' : '' }}>
                            <span class="text-sm text-ink">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-ink mb-1.5">Admin Note</label>
                    <textarea name="admin_note" rows="3"
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-400 resize-none"
                              placeholder="Internal notes…">{{ old('admin_note', $contact->admin_note) }}</textarea>
                </div>
                <button type="submit" class="w-full bg-ink hover:bg-ink-light text-white font-medium py-2.5 rounded-xl text-sm transition-colors">
                    Save Changes
                </button>
            </form>
        </div>

        {{-- Delete --}}
        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
              onsubmit="return confirm('Permanently delete this message?')">
            @csrf @method('DELETE')
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 font-medium py-2.5 px-4 rounded-xl text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Delete Message
            </button>
        </form>
    </div>
</div>
@endsection