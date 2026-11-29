@props([
    'title'  => '',
    'count'  => null,
    'status' => 'Pending Migration (Phase 3)',
    'icon'   => 'folder',
    'accent' => 'blue',
])

@php
    $accentStyles = [
        'blue' => [
            'bg' => 'rgba(37,99,235,0.12)',
            'border' => 'rgba(37,99,235,0.25)',
            'text' => 'text-blue-400',
            'badge' => 'badge-blue',
        ],
        'purple' => [
            'bg' => 'rgba(139,92,246,0.12)',
            'border' => 'rgba(139,92,246,0.25)',
            'text' => 'text-purple-400',
            'badge' => 'badge-purple',
        ],
        'cyan' => [
            'bg' => 'rgba(6,182,212,0.12)',
            'border' => 'rgba(6,182,212,0.25)',
            'text' => 'text-cyan-400',
            'badge' => 'badge-cyan',
        ],
        'amber' => [
            'bg' => 'rgba(245,158,11,0.12)',
            'border' => 'rgba(245,158,11,0.25)',
            'text' => 'text-amber-400',
            'badge' => 'badge-neutral',
        ],
        'emerald' => [
            'bg' => 'rgba(16,185,129,0.12)',
            'border' => 'rgba(16,185,129,0.25)',
            'text' => 'text-emerald-400',
            'badge' => 'badge-neutral',
        ],
    ][$accent] ?? [
        'bg' => 'rgba(37,99,235,0.12)',
        'border' => 'rgba(37,99,235,0.25)',
        'text' => 'text-blue-400',
        'badge' => 'badge-blue',
    ];
@endphp

<div
    class="rounded-2xl border p-5 card-hover relative flex flex-col justify-between overflow-hidden group"
    style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
>
    {{-- Ambient top subtle glow line --}}
    <div class="absolute top-0 left-0 right-0 h-0.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
        style="background: var(--gradient-primary-h);"></div>

    <div>
        {{-- Card Header: Icon & Category Status --}}
        <div class="flex items-center justify-between gap-2 mb-4">
            <div
                class="w-10 h-10 rounded-xl flex items-center justify-center border shadow-sm transition-transform duration-200 group-hover:scale-105"
                style="background: {{ $accentStyles['bg'] }}; border-color: {{ $accentStyles['border'] }};"
            >
                @switch($icon)
                    @case('folder')
                        <svg class="w-5 h-5 {{ $accentStyles['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"/>
                        </svg>
                        @break
                    @case('code')
                        <svg class="w-5 h-5 {{ $accentStyles['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/>
                        </svg>
                        @break
                    @case('briefcase')
                        <svg class="w-5 h-5 {{ $accentStyles['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                        </svg>
                        @break
                    @case('award')
                        <svg class="w-5 h-5 {{ $accentStyles['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9"/>
                        </svg>
                        @break
                    @case('mail')
                        <svg class="w-5 h-5 {{ $accentStyles['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        @break
                    @default
                        <svg class="w-5 h-5 {{ $accentStyles['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                @endswitch
            </div>

            @if($count === null)
                <span class="badge badge-neutral text-[10px] tracking-wide" title="Schema will be migrated in Phase 3">
                    Phase 3
                </span>
            @else
                <span class="badge badge-emerald text-[10px] tracking-wide">
                    Live
                </span>
            @endif
        </div>

        {{-- Metric Value --}}
        <div class="mb-1">
            @if($count !== null)
                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: var(--color-text-primary);">
                    {{ number_format($count) }}
                </span>
            @else
                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight opacity-50" style="color: var(--color-text-muted);">
                    —
                </span>
            @endif
        </div>

        {{-- Metric Label --}}
        <h3 class="text-xs sm:text-sm font-semibold tracking-wide" style="color: var(--color-text-secondary);">
            {{ $title }}
        </h3>
    </div>

    {{-- Bottom status note --}}
    <div class="mt-4 pt-3 border-t text-[11px] flex items-center justify-between" style="border-color: var(--color-border-subtle); color: var(--color-text-muted);">
        <span>{{ $status }}</span>
        @if($count === null)
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400" title="Table not created yet"></span>
        @else
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" title="Database connected"></span>
        @endif
    </div>
</div>
