{{--
    Navbar Component
    - Fixed top, backdrop blur
    - Transparent → solid on scroll (JS: initNavbar)
    - Responsive: horizontal (lg+), hamburger (mobile)
--}}

@php
    $cvPath = public_path('cv/maha-divta-sembiring-cv.pdf');
    $hasCv = file_exists($cvPath);
@endphp

<header
    id="navbar"
    class="navbar fixed top-0 left-0 right-0 z-50 border-b border-transparent"
    style="backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);"
    role="banner"
>
    <div class="container-portfolio">
        <div class="flex items-center justify-between h-16 lg:h-16">

            {{-- ── Brand / Logo ── --}}
            <a
                href="#hero"
                class="group flex items-center gap-2 text-xl font-bold tracking-tight no-underline"
                aria-label="Maha Divta Sembiring — Back to top"
            >
                <span class="flex items-center justify-center w-9 h-9 rounded-lg text-sm font-extrabold text-white"
                    style="background: var(--gradient-primary);">
                    MD
                </span>
                <span style="color: var(--color-text-primary);">
                    MAHA DIVTA SEMBIRING
                </span>
            </a>

            {{-- ── Desktop Navigation ── --}}
            <nav class="hidden lg:flex items-center gap-1" aria-label="Primary navigation">
                @foreach([
                    ['href' => '#hero',       'label' => 'Home'],
                    ['href' => '#about',      'label' => 'About'],
                    ['href' => '#skills',     'label' => 'Skills'],
                    ['href' => '#projects',   'label' => 'Projects'],
                    ['href' => '#experience', 'label' => 'Experience'],
                    ['href' => '#contact',    'label' => 'Contact'],
                ] as $link)
                    <a
                        href="{{ $link['href'] }}"
                        data-section="{{ ltrim($link['href'], '#') }}"
                        class="nav-link relative px-4 py-2 text-sm font-medium tracking-wide rounded-md transition-colors duration-200"
                        style="color: var(--color-text-secondary);"
                        onmouseover="this.style.color='var(--color-text-primary)'; this.style.backgroundColor='rgba(255,255,255,0.04)';"
                        onmouseout="this.style.color='var(--color-text-secondary)'; this.style.backgroundColor='transparent';"
                    >
                        {{ $link['label'] }}
                        {{-- Active underline indicator --}}
                        <span class="nav-link-indicator absolute bottom-0.5 left-4 right-4 h-0.5 rounded-full opacity-0 transition-opacity duration-200"
                            style="background: var(--gradient-primary-h);"></span>
                    </a>
                @endforeach
            </nav>

           {{-- CTA Buttons --}}
                @php
                    $cvExists = file_exists(public_path('cv/Maha-Divta-Sembiring_CV.pdf'));
                @endphp

            {{-- ── Desktop CTA ── --}}
            <div class="hidden lg:flex items-center gap-3">
                <a
                    @if($cvExists)
                        href="{{ asset('cv/Maha-Divta-Sembiring_CV.pdf') }}"
                        download
                    @else
                        href="javascript:void(0)"
                        data-cv-pending="true"
                        title="CV download is currently pending upload"
                    @endif
                    class="btn btn-primary text-sm px-5 py-2.5 inline-flex items-center gap-1.5"
                    aria-label="Download CV"
                >
                    {{-- Download icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Download CV</span>
                    @if(!$cvExists)
                        <span class="text-[10px] font-normal opacity-80">(Pending)</span>
                    @endif
                </a>
            </div>

            {{-- ── Mobile: Hamburger Button ── --}}
            <button
                id="menu-toggle"
                class="lg:hidden flex items-center justify-center w-10 h-10 rounded-lg border transition-colors duration-200"
                style="border-color: var(--color-border-default); color: var(--color-text-secondary); background: transparent;"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="mobile-menu"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

        </div>
    </div>
</header>

{{-- ── Mobile Menu Overlay ── --}}
<div
    id="menu-overlay"
    class="hidden fixed inset-0 z-40 bg-black/60"
    aria-hidden="true"
></div>

{{-- ── Mobile Menu Panel ── --}}
<div
    id="mobile-menu"
    class="fixed top-0 right-0 bottom-0 z-50 w-72 translate-x-full opacity-0 pointer-events-none transition-all duration-300 ease-out flex flex-col"
    style="background-color: var(--color-bg-elevated); border-left: 1px solid var(--color-border-subtle);"
    role="dialog"
    aria-modal="true"
    aria-label="Navigation menu"
>
    {{-- Mobile Menu Header --}}
    <div class="flex items-center justify-between px-6 py-5 border-b" style="border-color: var(--color-border-subtle);">
        <span class="text-base font-bold" style="color: var(--color-text-primary);">
            MAHA<span style="color: var(--color-accent-blue);">.</span>DEV
        </span>
        <button
            id="menu-close"
            class="flex items-center justify-center w-9 h-9 rounded-lg transition-colors duration-200"
            style="color: var(--color-text-muted); background: transparent;"
            aria-label="Close navigation menu"
            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.06)'; this.style.color='var(--color-text-primary)';"
            onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--color-text-muted)';"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile Nav Links --}}
    <nav class="flex-1 overflow-y-auto px-4 py-6" aria-label="Mobile navigation">
        <ul class="flex flex-col gap-1" role="list">
            @foreach([
                ['href' => '#hero',       'label' => 'Home',       'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['href' => '#about',      'label' => 'About',      'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['href' => '#skills',     'label' => 'Skills',     'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
                ['href' => '#projects',   'label' => 'Projects',   'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                ['href' => '#experience', 'label' => 'Experience', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['href' => '#contact',   'label' => 'Contact',    'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ] as $link)
                <li role="listitem">
                    <a
                        href="{{ $link['href'] }}"
                        class="mobile-nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-all duration-200"
                        style="color: var(--color-text-secondary);"
                        onmouseover="this.style.backgroundColor='rgba(37,99,235,0.08)'; this.style.color='var(--color-text-primary)';"
                        onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--color-text-secondary)';"
                    >
                        <span class="flex items-center justify-center w-8 h-8 rounded-lg flex-shrink-0"
                            style="background: rgba(37,99,235,0.1);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="color: var(--color-accent-blue-light);">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/>
                            </svg>
                        </span>
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Mobile Menu Footer --}}
    <div class="px-4 pb-6 pt-4 border-t" style="border-color: var(--color-border-subtle);">
        <a
            @if($hasCv)
                href="{{ asset('cv/maha-divta-sembiring-cv.pdf') }}"
                download
            @else
                href="javascript:void(0)"
                data-cv-pending="true"
                title="CV download is currently pending upload"
            @endif
            class="btn btn-primary w-full text-sm inline-flex items-center justify-center gap-2"
            aria-label="Download CV"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span>Download CV</span>
            @if(!$hasCv)
                <span class="text-[10px] font-normal opacity-80">(Pending)</span>
            @endif
        </a>
    </div>
</div>

{{-- Active nav link style injected via JS --}}
<style>
    .nav-link-active {
        color: var(--color-text-primary) !important;
        background-color: rgba(255,255,255,0.04) !important;
    }
    .nav-link-active .nav-link-indicator {
        opacity: 1 !important;
    }
</style>
