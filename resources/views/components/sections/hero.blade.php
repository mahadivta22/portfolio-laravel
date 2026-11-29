{{--
    Hero Section Component
    - Two-column layout: left (text) | right (visual)
    - Entrance animations with staggered delay
    - Floating tech badge decorations
    - Responsive: stacked on mobile, 2-col on lg+
--}}

<section
    id="hero"
    class="relative min-h-screen flex items-center overflow-hidden"
    style="padding-top: 5rem; padding-bottom: 5rem;"
    aria-label="Hero section"
>

    {{-- ── Background Decorations ── --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        {{-- Blue glow blob — left --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full blur-3xl opacity-25 float-slow"
            style="background: radial-gradient(circle, rgba(37,99,235,0.6) 0%, transparent 70%);"></div>

        {{-- Purple glow blob — right --}}
        <div class="absolute top-1/4 -right-32 w-80 h-80 rounded-full blur-3xl opacity-20 float-normal"
            style="background: radial-gradient(circle, rgba(139,92,246,0.6) 0%, transparent 70%); animation-delay: -2s;"></div>

        {{-- Small cyan blob — bottom left --}}
        <div class="absolute bottom-24 left-1/4 w-48 h-48 rounded-full blur-2xl opacity-15 float-fast"
            style="background: radial-gradient(circle, rgba(6,182,212,0.5) 0%, transparent 70%); animation-delay: -1s;"></div>

        {{-- Subtle grid pattern --}}
        <div class="absolute inset-0 opacity-[0.03]"
            style="background-image: linear-gradient(var(--color-border-default) 1px, transparent 1px), linear-gradient(90deg, var(--color-border-default) 1px, transparent 1px); background-size: 60px 60px;"></div>
    </div>

    <div class="container-portfolio relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

            {{-- ═══════════════════════════════════
                 LEFT COLUMN — Text Content
            ═══════════════════════════════════ --}}
            <div class="flex-1 text-center lg:text-left max-w-2xl mx-auto lg:mx-0">

                {{-- Greeting Badge --}}
                <div class="hero-animate-1 inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium mb-6 border"
                    style="background: rgba(37,99,235,0.08); border-color: rgba(37,99,235,0.2); color: var(--color-accent-blue-light);">
                    <span class="w-2 h-2 rounded-full animate-pulse" style="background: var(--color-accent-blue);"></span>
                    Available for opportunities
                </div>

                {{-- Greeting text --}}
                <p class="hero-animate-2 text-lg font-medium mb-2" style="color: var(--color-text-secondary);">
                    Hello, I'm
                </p>

                {{-- Name --}}
                <h1 class="hero-animate-3 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-none mb-4">
                    <span class="gradient-text">Maha Divta</span>
                    <br>
                    <span style="color: var(--color-text-primary);">Sembiring</span>
                </h1>

                {{-- Professional Title --}}
                <div class="hero-animate-4 flex items-center justify-center lg:justify-start gap-3 mb-3">
                    <span class="text-xl sm:text-2xl font-semibold" style="color: var(--color-text-primary);">
                        Full-Stack Developer
                    </span>
                </div>

                {{-- Supporting text --}}
                <p class="hero-animate-4 text-base font-medium tracking-widest uppercase mb-6"
                    style="color: var(--color-accent-blue-light);">
                    Focused on Front-End Development
                </p>

                {{-- Description --}}
                <p class="hero-animate-5 text-base sm:text-lg leading-relaxed mb-10 max-w-xl mx-auto lg:mx-0"
                    style="color: var(--color-text-secondary);">
                    I build modern, responsive, and user-friendly digital experiences by combining
                    creative interface design with functional web development.
                </p>

                {{-- CTA Buttons --}}
                @php
                    $cvExists = file_exists(public_path('cv/Maha-Divta-Sembiring_CV.pdf'));
                @endphp
                <div class="hero-animate-6 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 mb-10">
                    <a href="#projects" class="btn btn-primary text-sm w-full sm:w-auto px-7 py-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                        View My Projects
                    </a>
                    <a
                        @if($cvExists)
                            href="{{ asset('cv/Maha-Divta-Sembiring_CV.pdf') }}"
                            download
                        @else
                            href="javascript:void(0)"
                            data-cv-pending="true"
                            title="CV download is currently pending upload"
                        @endif
                        class="btn btn-outline text-sm w-full sm:w-auto px-7 py-3 inline-flex items-center justify-center gap-1.5"
                        aria-label="Download CV"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Download CV</span>
                        @if(!$cvExists)
                            <span class="text-[10px] font-normal opacity-80">(Pending)</span>
                        @endif
                    </a>
                </div>

                {{-- Social Links --}}
                <div class="hero-animate-6 flex items-center justify-center lg:justify-start gap-3">
                    <span class="text-sm font-medium mr-1" style="color: var(--color-text-muted);">Find me on</span>

                    {{-- GitHub --}}
                    <a
                        href="https://github.com/mahadivta22"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-icon"
                        aria-label="GitHub profile"
                        title="GitHub (Placeholder)"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </a>

                    {{-- LinkedIn --}}
                    <a
                        href="https://linkedin.com/in/maha-divta-sembiring/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-icon"
                        aria-label="LinkedIn profile"
                        title="LinkedIn"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>

                    {{-- Email --}}
                    <a
                        href="mailto:contact@mahadivta.dev"
                        class="btn-icon"
                        aria-label="Send email"
                        title="Email (Placeholder)"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </a>
                </div>

            </div>

            {{-- ═══════════════════════════════════
                 RIGHT COLUMN — Visual / Illustration
            ═══════════════════════════════════ --}}
            <div class="flex-shrink-0 w-full max-w-sm lg:max-w-md hero-visual-animate">

                {{-- Main Visual Card --}}
                <div class="relative">

                    {{-- Outer glow ring --}}
                    <div class="absolute -inset-4 rounded-3xl opacity-30 blur-xl"
                        style="background: var(--gradient-primary); animation: pulseGlow 3s ease-in-out infinite;"></div>

                    {{-- Main card --}}
                    <div class="relative rounded-2xl overflow-hidden border"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">

                        {{-- Card header bar (like a code editor) --}}
                        <div class="flex items-center gap-2 px-4 py-3 border-b"
                            style="background: var(--color-bg-elevated); border-color: var(--color-border-subtle);">
                            <span class="w-3 h-3 rounded-full" style="background: #EF4444;"></span>
                            <span class="w-3 h-3 rounded-full" style="background: #F59E0B;"></span>
                            <span class="w-3 h-3 rounded-full" style="background: #22C55E;"></span>
                            <span class="ml-3 text-xs font-mono" style="color: var(--color-text-muted);">portfolio.dev</span>
                        </div>

                        {{-- Code-like content --}}
                        <div class="p-6 font-mono text-sm space-y-3">
                            {{-- Line 1 --}}
                            <div class="flex items-center gap-2">
                                <span style="color: var(--color-text-muted);">01</span>
                                <span style="color: #A78BFA;">const</span>
                                <span style="color: #60A5FA;">developer</span>
                                <span style="color: var(--color-text-secondary);">=</span>
                                <span style="color: #34D399;">{'{}'}</span>
                            </div>
                            {{-- Line 2 --}}
                            <div class="flex items-center gap-2 pl-4">
                                <span style="color: var(--color-text-muted);">02</span>
                                <span style="color: #60A5FA;">name</span>
                                <span style="color: var(--color-text-secondary);">:</span>
                                <span style="color: #FBBF24;">"Maha Divta"</span>
                            </div>
                            {{-- Line 3 --}}
                            <div class="flex items-center gap-2 pl-4">
                                <span style="color: var(--color-text-muted);">03</span>
                                <span style="color: #60A5FA;">role</span>
                                <span style="color: var(--color-text-secondary);">:</span>
                                <span style="color: #FBBF24;">"Full-Stack Dev"</span>
                            </div>
                            {{-- Line 4 --}}
                            <div class="flex items-center gap-2 pl-4">
                                <span style="color: var(--color-text-muted);">04</span>
                                <span style="color: #60A5FA;">focus</span>
                                <span style="color: var(--color-text-secondary);">:</span>
                                <span style="color: #FBBF24;">"Front-End"</span>
                            </div>
                            {{-- Line 5 --}}
                            <div class="flex items-center gap-2 pl-4">
                                <span style="color: var(--color-text-muted);">05</span>
                                <span style="color: #60A5FA;">skills</span>
                                <span style="color: var(--color-text-secondary);">:</span>
                                <span style="color: #34D399;">[ ... ]</span>
                            </div>
                            {{-- Line 6 --}}
                            <div class="flex items-center gap-2">
                                <span style="color: var(--color-text-muted);">06</span>
                                <span style="color: #34D399;">{'}'}</span>
                            </div>

                            {{-- Blinking cursor --}}
                            <div class="flex items-center gap-2 mt-2">
                                <span style="color: var(--color-text-muted);">07</span>
                                <span class="w-2 h-5 rounded-sm" style="background: var(--color-accent-blue); animation: fadeIn 1s ease infinite alternate;"></span>
                            </div>
                        </div>

                        {{-- Status bar --}}
                        <div class="flex items-center justify-between px-4 py-2 border-t text-xs font-mono"
                            style="background: var(--color-bg-elevated); border-color: var(--color-border-subtle);">
                            <div class="flex items-center gap-3">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full" style="background: var(--color-status-success);"></span>
                                    <span style="color: var(--color-text-muted);">Active</span>
                                </span>
                                <span style="color: var(--color-text-muted);">Laravel v13</span>
                            </div>
                            <span style="color: var(--color-text-muted);">PHP 8.3</span>
                        </div>
                    </div>

                    {{-- ── Floating Tech Badges ── --}}

                    {{-- Laravel badge — top right --}}
                    <div class="absolute -top-4 -right-4 flex items-center gap-2 px-3 py-2 rounded-xl border shadow-lg float-normal"
                        style="background: var(--color-bg-elevated); border-color: var(--color-border-default); animation-delay: -1s;">
                        <span class="text-base" aria-hidden="true">⚡</span>
                        <span class="text-xs font-semibold" style="color: var(--color-text-primary);">Laravel</span>
                    </div>

                    {{-- React badge — left --}}
                    <div class="absolute top-1/3 -left-10 flex items-center gap-2 px-3 py-2 rounded-xl border shadow-lg float-slow"
                        style="background: var(--color-bg-elevated); border-color: var(--color-border-default); animation-delay: -2.5s;">
                        <span class="text-base" aria-hidden="true">⚛️</span>
                        <span class="text-xs font-semibold" style="color: var(--color-text-primary);">React</span>
                    </div>

                    {{-- Tailwind badge — bottom left --}}
                    <div class="absolute -bottom-4 -left-4 flex items-center gap-2 px-3 py-2 rounded-xl border shadow-lg float-fast"
                        style="background: var(--color-bg-elevated); border-color: var(--color-border-default); animation-delay: -0.5s;">
                        <span class="text-base" aria-hidden="true">🎨</span>
                        <span class="text-xs font-semibold" style="color: var(--color-text-primary);">Tailwind</span>
                    </div>

                    {{-- MySQL badge — bottom right --}}
                    <div class="absolute -bottom-4 -right-4 flex items-center gap-2 px-3 py-2 rounded-xl border shadow-lg float-normal"
                        style="background: var(--color-bg-elevated); border-color: var(--color-border-default); animation-delay: -3s;">
                        <span class="text-base" aria-hidden="true">🗄️</span>
                        <span class="text-xs font-semibold" style="color: var(--color-text-primary);">MySQL</span>
                    </div>

                </div>

                {{-- Stats row below card --}}
                <div class="grid grid-cols-3 gap-3 mt-10">
                    @foreach([
                        ['number' => '2+',    'label' => 'Years Exp.'],
                        ['number' => '10+',   'label' => 'Projects'],
                        ['number' => '100%',  'label' => 'Dedication'],
                    ] as $stat)
                        <div class="text-center p-3 rounded-xl border"
                            style="background: var(--color-bg-surface); border-color: var(--color-border-subtle);">
                            <div class="text-xl font-extrabold text-gradient">
                                {{ $stat['number'] }}
                            </div>
                            <div class="text-xs mt-0.5" style="color: var(--color-text-muted);">
                                {{ $stat['label'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
            {{-- end right column --}}

        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-50 hero-animate-6"
        aria-hidden="true">
        <span class="text-xs tracking-widest uppercase" style="color: var(--color-text-muted);">Scroll</span>
        <div class="w-5 h-9 rounded-full border-2 flex items-start justify-center p-1.5"
            style="border-color: var(--color-border-default);">
            <div class="w-1 h-2 rounded-full" style="background: var(--color-accent-blue); animation: float 1.5s ease-in-out infinite;"></div>
        </div>
    </div>

</section>
