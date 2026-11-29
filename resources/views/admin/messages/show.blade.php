@extends('admin.layouts.app')

@section('title', 'View Message')
@section('page_title', 'Message Detail')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.messages.index') }}"
                class="p-2 rounded-xl border text-slate-400 hover:text-white hover:bg-white/5 transition-colors"
                style="border-color: var(--color-border-subtle);">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-extrabold text-white">Message Details</h1>
                <p class="text-xs text-slate-400">Received {{ $message->created_at->format('d F Y, H:i') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="px-4 py-2 rounded-xl border text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors"
                    style="border-color: var(--color-border-default);">
                    {{ $message->is_read ? 'Mark as Unread' : 'Mark as Read' }}
                </button>
            </form>

            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                onsubmit="return confirm('Delete this message permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-rose-300 border border-rose-500/30 hover:bg-rose-500/15 transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>

    {{-- Message Card --}}
    <div class="rounded-2xl border p-6 sm:p-8 space-y-6"
        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b"
            style="border-color: var(--color-border-subtle);">
            <div class="space-y-1">
                <p class="text-xs font-mono uppercase tracking-wider text-slate-400">From</p>
                <h2 class="text-lg font-bold text-white">{{ $message->name }}</h2>
                <a href="mailto:{{ $message->email }}" class="text-xs text-blue-400 hover:underline font-mono">
                    {{ $message->email }}
                </a>
            </div>

            <div class="flex flex-col sm:items-end gap-1.5">
                @if($message->is_read)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold"
                        style="background: rgba(16,185,129,0.12); color: #34D399; border: 1px solid rgba(16,185,129,0.25);">
                        Read
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold"
                        style="background: rgba(37,99,235,0.14); color: #60A5FA; border: 1px solid rgba(37,99,235,0.3);">
                        Unread
                    </span>
                @endif
                <span class="text-[11px] font-mono text-slate-500">{{ $message->created_at->diffForHumans() }}</span>
            </div>
        </div>

        <div class="space-y-2">
            <p class="text-xs font-mono uppercase tracking-wider text-slate-400">Subject</p>
            <p class="text-base font-bold text-white">{{ $message->subject }}</p>
        </div>

        <div class="space-y-2">
            <p class="text-xs font-mono uppercase tracking-wider text-slate-400">Message</p>
            <div class="rounded-xl border p-5 text-sm text-slate-200 leading-relaxed whitespace-pre-line"
                style="background: var(--color-bg-base); border-color: var(--color-border-subtle);">
                {{ $message->message }}
            </div>
        </div>

        <div class="pt-4 border-t flex flex-wrap items-center justify-between gap-3"
            style="border-color: var(--color-border-subtle);">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition-opacity hover:opacity-90 shadow-md"
                style="background: var(--gradient-primary);">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
                <span>Reply via Email</span>
            </a>

            @if($message->ip_address)
                <span class="text-[11px] font-mono text-slate-500">IP: {{ $message->ip_address }}</span>
            @endif
        </div>
    </div>
</div>
@endsection
