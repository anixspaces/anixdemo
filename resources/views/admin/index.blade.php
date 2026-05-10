@extends('layouts.admin')
@section('title', 'Messages')
@section('subtitle', 'Customer enquiries and contact form submissions')

@section('content')
{{-- Filter bar --}}
<div class="bg-white rounded-xl shadow-soft p-4 mb-5 flex gap-3 flex-wrap items-center">
    <form method="GET" class="flex gap-3 flex-wrap flex-1">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by name or email…"
               class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-400 w-52">
        <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-400">
            <option value="">All Status</option>
            <option value="unread"  {{ request('status') === 'unread'  ? 'selected' : '' }}>Unread</option>
            <option value="read"    {{ request('status') === 'read'    ? 'selected' : '' }}>Read</option>
            <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Replied</option>
        </select>
        <button type="submit" class="bg-ink text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-ink-light transition-colors">Filter</button>
        <a href="{{ route('admin.contacts.index') }}" class="text-sm text-ink-muted hover:text-ink py-2 transition-colors">Clear</a>
    </form>
</div>

<div class="bg-white rounded-xl shadow-soft overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-ink-muted uppercase tracking-wider">From</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-ink-muted uppercase tracking-wider">Subject</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-ink-muted uppercase tracking-wider">Status</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-ink-muted uppercase tracking-wider">Received</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-ink-muted uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($contacts as $contact)
                <tr class="hover:bg-gray-50 transition-colors {{ $contact->status === 'unread' ? 'font-medium' : '' }}">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            @if($contact->status === 'unread')
                                <span class="w-2 h-2 rounded-full bg-brand-600 shrink-0"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-gray-200 shrink-0"></span>
                            @endif
                            <div>
                                <p class="text-ink">{{ $contact->name }}</p>
                                <p class="text-xs text-ink-muted font-normal">{{ $contact->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-ink max-w-xs truncate">{{ $contact->subject }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium
                            {{ $contact->status === 'unread'  ? 'bg-brand-100 text-brand-700'  : '' }}
                            {{ $contact->status === 'read'    ? 'bg-blue-100 text-blue-700'    : '' }}
                            {{ $contact->status === 'replied' ? 'bg-green-100 text-green-700'  : '' }}">
                            {{ ucfirst($contact->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-ink-muted text-xs">{{ $contact->created_at->format('d M Y, g:i A') }}</td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}"
                               class="text-brand-600 hover:text-brand-700 text-xs font-medium px-3 py-1.5 bg-brand-50 hover:bg-brand-100 rounded-lg transition-colors">
                                View
                            </a>
                            <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
                                  onsubmit="return confirm('Delete this message?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition-colors p-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-ink-muted">No messages found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4 border-t border-gray-50">{{ $contacts->withQueryString()->links() }}</div>
</div>
@endsection