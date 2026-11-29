{{--
    Section Heading — Reusable UI Component
    Props:
        eyebrow  : small label text above title (optional)
        title    : main heading text
        subtitle : description below title (optional)
        align    : 'center' (default) | 'left'
--}}

@props([
    'eyebrow'  => null,
    'title'    => '',
    'subtitle' => null,
    'align'    => 'center',
])

@php
    $alignClasses = $align === 'center' ? 'text-center items-center' : 'text-left items-start';
@endphp

<div class="flex flex-col {{ $alignClasses }} reveal">
    {{-- Eyebrow label --}}
    @if($eyebrow)
        <span class="text-xs font-semibold tracking-widest uppercase mb-3"
            style="color: var(--color-accent-blue-light);">
            {{ $eyebrow }}
        </span>
    @endif

    {{-- Main title --}}
    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight"
        style="color: var(--color-text-primary);">
        {{ $title }}
    </h2>

    {{-- Accent line --}}
    <div class="w-16 h-0.5 rounded-full mt-5 {{ $align === 'center' ? 'mx-auto' : '' }}"
        style="background: var(--gradient-primary-h);"></div>

    {{-- Subtitle --}}
    @if($subtitle)
        <p class="text-base sm:text-lg leading-relaxed mt-5 {{ $align === 'center' ? 'max-w-2xl mx-auto' : 'max-w-2xl' }}"
            style="color: var(--color-text-secondary);">
            {{ $subtitle }}
        </p>
    @endif
</div>
