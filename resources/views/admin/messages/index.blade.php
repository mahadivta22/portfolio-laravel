@extends('admin.layouts.app')

@section('title', 'Messages Inbox')
@section('page_title', 'Messages')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Messages Inbox
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Review and manage contact inquiries submitted through your portfolio website.
            </p>
        </div>
        @if($counts['unread'] > 0)
            <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border text-xs font-semibold"
                style="background: rgba(37,99,235,0.12); border-color: rgba(37,99,235,0.3); color: #60A5FA;">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                {{ $counts['unread'] }} Unread {{ Str::plural('Message', $counts['unread']) }}
            </span>
        @endif
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-white">{{ $counts['all'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Total Messages</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-blue-400">{{ $counts['unread'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Unread</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-emerald-400">{{ $counts['read'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Read</p>
        </div>
    </div>

    {{-- Search & Status Filter --}}
    <form method="GET" action="{{ route('admin.messages.index') }}"
        class="rounded-2xl border p-4 sm:p-5"
        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by sender name, email, subject, or message..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
            </div>

            <select name="status"
                class="px-3 py-2.5 rounded-xl border text-sm text-slate-300 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <option value="">All Messages</option>
                <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread Only</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read Only</option>
            </select>

            <button type="submit"
                class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 flex-shrink-0"
                style="background: rgba(37,99,235,0.85);">
                Filter
            </button>

            @if(request()->hasAny(['search', 'status']) && (request('search') || request('status')))
                <a href="{{ route('admin.messages.index') }}"
                    class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white border border-white/10 hover:bg-white/5 transition-all flex-shrink-0 flex items-center justify-center">
                    Clear
                </a>
            @endif
        </div>
    </form>

    {{-- Messages Table --}}
    <div class="rounded-2xl border overflow-hidden" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
        @if($messages->isEmpty())
            <div class="py-20 px-6 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center border mb-4 shadow-inner"
                    style="background: rgba(16,185,129,0.08); border-color: rgba(16,185,129,0.2);">
                    <svg class="w-8 h-8 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-white mb-1">No messages found</h3>
                <p class="text-xs text-slate-400 max-w-xs">
                    @if(request()->hasAny(['search', 'status']))
                        No messages match your search or status filter.
                    @else
                        Incoming inquiries from the public contact form will appear here.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left" style="border-color: var(--color-border-subtle);">
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Sender</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Subject &amp; Preview</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden sm:table-cell">Status</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden md:table-cell">Received</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="divide-color: var(--color-border-subtle);">
                        @foreach($messages as $msg)
                            <tr class="hover:bg-white/[0.02] transition-colors {{ ! $msg->is_read ? 'bg-blue-500/[0.03]' : '' }}">
                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-center gap-2.5">
                                        @if(! $msg->is_read)
                                            <span class="w-2 h-2 rounded-full bg-blue-400 flex-shrink-0" title="Unread"></span>
                                        @else
                                            <span class="w-2 h-2 rounded-full bg-slate-600 flex-shrink-0" title="Read"></span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-sm {{ ! $msg->is_read ? 'font-bold text-white' : 'font-medium text-slate-200' }} truncate max-w-[180px]">
                                                {{ $msg->name }}
                                            </p>
                                            <p class="text-xs text-slate-500 truncate max-w-[180px]">{{ $msg->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="block group no-underline">
                                        <p class="text-sm {{ ! $msg->is_read ? 'font-bold text-white' : 'font-medium text-slate-300' }} group-hover:text-blue-400 transition-colors truncate max-w-[300px]">
                                            {{ $msg->subject }}
                                        </p>
                                        <p class="text-xs text-slate-500 truncate max-w-[320px] mt-0.5">
                                            {{ Str::limit($msg->message, 80) }}
                                        </p>
                                    </a>
                                </td>

                                <td class="px-5 py-4 align-top hidden sm:table-cell">
                                    @if(! $msg->is_read)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                            style="background: rgba(37,99,235,0.14); color: #60A5FA; border: 1px solid rgba(37,99,235,0.3);">
                                            Unread
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                            style="background: rgba(16,185,129,0.12); color: #34D399; border: 1px solid rgba(16,185,129,0.25);">
                                            Read
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top hidden md:table-cell">
                                    <span class="text-xs text-slate-400">{{ $msg->created_at->format('d M Y, H:i') }}</span>
                                </td>

                                <td class="px-5 py-4 align-top text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.messages.show', $msg) }}"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 transition-colors"
                                            title="Open message">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.messages.toggle-read', $msg) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-400 hover:bg-emerald-500/10 transition-colors"
                                                title="{{ $msg->is_read ? 'Mark as unread' : 'Mark as read' }}">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51"/>
                                                </svg>
                                            </button>
                                        </form>

                                        <button type="button"
                                            onclick="confirmDelete('{{ $msg->id }}', '{{ addslashes($msg->name) }}')"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors"
                                            title="Delete message">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($messages->hasPages())
                <div class="px-5 py-4 border-t" style="border-color: var(--color-border-subtle);">
                    {{ $messages->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    aria-modal="true" role="dialog">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
    <div class="relative w-full max-w-sm rounded-2xl border p-6 shadow-2xl"
        style="background: #0F172A; border-color: var(--color-border-default);">
        <div class="flex items-start gap-4 mb-5">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                style="background: rgba(239,68,68,0.15);">
                <svg class="w-5 h-5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-white text-sm">Delete Message</h3>
                <p class="text-xs text-slate-400 mt-1">
                    Delete message from <strong id="delete-sender-name" class="text-white"></strong>? This action cannot be undone.
                </p>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="closeDeleteModal()"
                class="flex-1 py-2 rounded-xl border text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors"
                style="border-color: var(--color-border-default);">
                Cancel
            </button>
            <form id="delete-form" method="POST" action="" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full py-2 rounded-xl text-sm font-semibold text-white transition-colors"
                    style="background: rgba(239,68,68,0.9);">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('delete-sender-name').textContent = name;
    document.getElementById('delete-form').action = `/admin/messages/${id}`;
    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});
</script>
@endpush
