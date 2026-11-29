{{--
    Selected Projects Section
    - Showcase for 3 featured projects: CattleAI, Senaraya, and Coming Soon
    - Responsive 3-col desktop (lg:grid-cols-3), 2-col tablet (md:grid-cols-2), 1-col mobile
    - Clean mockups, tech badges, contribution highlights, and detail modal
--}}

@props(['projects' => collect()])

<section
    id="projects"
    class="relative py-16 lg:py-24 overflow-hidden"
    aria-label="Selected projects section"
>
    {{-- Background subtle ambient glow --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 -left-48 w-96 h-96 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(37,99,235,0.45) 0%, transparent 70%);"></div>
        <div class="absolute bottom-1/4 -right-48 w-96 h-96 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);"></div>
    </div>

    <div class="container-portfolio relative z-10">

        {{-- Section Heading --}}
        <x-ui.section-heading
            eyebrow="MY WORK"
            title="Featured Projects"
            subtitle="A selection of projects that demonstrate my experience in building web and mobile applications."
        />

        @if($projects->isNotEmpty())
            {{-- Dynamic Projects Grid from Database --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mt-12 lg:mt-16 items-stretch">
                @foreach($projects as $project)
                    <article
                        class="reveal rounded-2xl border p-5 sm:p-6 card-hover flex flex-col h-full relative group"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                    >
                        {{-- Preview Thumbnail or Visual Fallback --}}
                        <a href="{{ route('projects.show', $project) }}"
                            class="relative w-full aspect-[16/10] shrink-0 rounded-xl overflow-hidden mb-5 border flex items-center justify-center select-none"
                            style="background: linear-gradient(145deg, #0a1124 0%, #111a36 100%); border-color: var(--color-border-subtle);">
                            @if($project->thumbnail_url)
                                <img
                                    src="{{ $project->thumbnail_url }}"
                                    alt="{{ $project->title }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center transition-transform duration-500 group-hover:scale-105">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center border mb-2.5"
                                        style="background: rgba(37,99,235,0.12); border-color: rgba(37,99,235,0.3);">
                                        <svg class="w-6 h-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-semibold text-white line-clamp-1 px-2">{{ $project->title }}</span>
                                    <span class="text-[10px] font-mono text-slate-400 mt-0.5 line-clamp-1 px-2">{{ $project->category }}</span>
                                </div>
                            @endif

                            @if($project->featured)
                                <div class="absolute top-2.5 right-2.5">
                                    <span class="badge badge-purple text-[10px]">Featured</span>
                                </div>
                            @endif
                        </a>

                        {{-- Category & Date Row (Uniform Height) --}}
                        <div class="min-h-[1.75rem] mb-2.5 flex items-center justify-between gap-2">
                            <span class="badge badge-blue truncate max-w-[75%]" title="{{ $project->category }}">{{ $project->category }}</span>
                            <span class="text-[11px] font-mono shrink-0" style="color: var(--color-text-muted);">
                                {{ $project->project_date ?: '—' }}
                            </span>
                        </div>

                        {{-- Title (Uniform 2-Line Area) --}}
                        <h3 class="text-lg sm:text-xl font-bold leading-snug tracking-tight mb-2 min-h-[3.25rem] sm:min-h-[3.5rem] line-clamp-2 group-hover:text-blue-400 transition-colors"
                            style="color: var(--color-text-primary);">
                            <a href="{{ route('projects.show', $project) }}" class="no-underline text-inherit">
                                {{ $project->title }}
                            </a>
                        </h3>

                        {{-- Description (Max 4 Lines, Uniform Area) --}}
                        <p class="text-sm leading-relaxed mb-4 min-h-[5.5rem] line-clamp-4" style="color: var(--color-text-secondary);">
                            {{ $project->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 220) }}
                        </p>

                        {{-- My Role Area (Uniform Minimum Height) --}}
                        <div class="mb-4 p-3 rounded-lg border text-xs min-h-[4.75rem] flex flex-col justify-center"
                            style="background: rgba(255,255,255,0.03); border-color: var(--color-border-subtle);">
                            <span class="font-semibold block mb-1" style="color: var(--color-text-primary);">My Role:</span>
                            <span class="line-clamp-2 leading-relaxed" style="color: var(--color-text-secondary);">
                                {{ $project->role ?: 'Full-Stack Development & Implementation' }}
                            </span>
                        </div>

                        {{-- Technology Badges (Consistent Spacing & Area) --}}
                        <div class="flex flex-wrap items-start content-start gap-1.5 mb-5 min-h-[3.75rem]">
                            @foreach(array_slice($project->technologies ?? [], 0, 5) as $tech)
                                <span class="badge badge-neutral text-xs">{{ $tech }}</span>
                            @endforeach
                        </div>

                        {{-- Card Actions (Aligned at Bottom) --}}
                        <div class="flex items-center gap-2 pt-3.5 border-t mt-auto" style="border-color: var(--color-border-subtle);">
                            <a
                                href="{{ route('projects.show', $project) }}"
                                class="btn btn-primary text-xs py-2 px-3 flex-1 min-w-0 inline-flex items-center justify-center gap-1.5"
                            >
                                <span>View Details</span>
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>

                            @if($project->github_url)
                                <a
                                    href="{{ $project->github_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-outline text-xs py-2 px-2.5 inline-flex items-center justify-center gap-1 shrink-0"
                                    title="View Repository on GitHub"
                                    aria-label="{{ $project->title }} repository on GitHub"
                                >
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                    </svg>
                                    <span>GitHub</span>
                                </a>
                            @endif

                            @if($project->demo_url)
                                <a
                                    href="{{ $project->demo_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-outline text-xs py-2 px-2.5 inline-flex items-center justify-center gap-1 shrink-0"
                                    title="Visit Live Demo"
                                    aria-label="{{ $project->title }} live demo"
                                >
                                    <span>Live</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- View All Projects Link --}}
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('projects.index') }}"
                    class="btn btn-outline text-sm px-6 py-2.5 inline-flex items-center gap-2">
                    <span>Explore All Projects</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
                <a href="{{ route('certificates.index') }}"
                    class="btn btn-outline text-sm px-6 py-2.5 inline-flex items-center gap-2">
                    <span>View Certificates</span>
                </a>
            </div>
        @else
            {{-- Fallback Static Showcase when DB table is empty/unmigrated --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mt-12 lg:mt-16 items-stretch">

            {{-- ══════════════════════════════════════════════
                 PROJECT 1: CattleAI — Cattle Disease Detection
            ══════════════════════════════════════════════ --}}
            <div
                class="reveal rounded-2xl border p-5 sm:p-6 card-hover flex flex-col h-full relative group"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
            >
                {{-- Preview Mockup --}}
                <div
                    class="relative w-full aspect-[16/10] rounded-xl overflow-hidden mb-5 border flex items-center justify-center p-3 select-none"
                    style="background: linear-gradient(145deg, #0a1124 0%, #111a36 100%); border-color: var(--color-border-subtle);"
                >
                    {{-- Ambient light behind mockup --}}
                    <div class="absolute inset-0 opacity-20 pointer-events-none"
                        style="background: radial-gradient(circle at 50% 40%, rgba(139,92,246,0.4) 0%, transparent 70%);"></div>

                    {{-- Illustrative Mobile Device Frame Mockup --}}
                    <div
                        class="w-40 sm:w-44 h-full rounded-2xl border border-white/10 p-2.5 flex flex-col justify-between relative shadow-2xl transition-transform duration-500 group-hover:scale-105"
                        style="background: #080D1A;"
                    >
                        {{-- Top status bar & camera notch --}}
                        <div class="flex items-center justify-between px-1">
                            <span class="text-[9px] font-mono" style="color: var(--color-text-muted);">09:41</span>
                            <div class="w-10 h-2.5 rounded-full bg-white/10 flex items-center justify-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                            </div>
                            <span class="text-[9px] font-mono text-cyan-400">AI SCAN</span>
                        </div>

                        {{-- Scanner Viewfinder --}}
                        <div class="relative my-auto py-2 flex flex-col items-center justify-center">
                            {{-- Viewfinder Reticle / Bounding box --}}
                            <div class="relative w-28 h-20 rounded-lg border border-dashed border-cyan-400/40 flex items-center justify-center p-1.5">
                                {{-- Corner accents --}}
                                <span class="absolute -top-1 -left-1 w-2.5 h-2.5 border-t-2 border-l-2 border-cyan-400"></span>
                                <span class="absolute -top-1 -right-1 w-2.5 h-2.5 border-t-2 border-r-2 border-cyan-400"></span>
                                <span class="absolute -bottom-1 -left-1 w-2.5 h-2.5 border-b-2 border-l-2 border-cyan-400"></span>
                                <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 border-b-2 border-r-2 border-cyan-400"></span>

                                {{-- AI Detection Target --}}
                                <div class="text-center">
                                    <div class="w-6 h-6 mx-auto mb-1 rounded-full border border-purple-400/50 flex items-center justify-center">
                                        <span class="w-2 h-2 rounded-full bg-purple-400 animate-ping"></span>
                                    </div>
                                    <span class="text-[9px] font-semibold tracking-wider text-white">YOLOv8 DETECT</span>
                                </div>
                            </div>

                            {{-- Health Status Chip --}}
                            <div class="mt-2 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span class="text-[9px] font-medium text-emerald-300">Analysis: Normal (98.4%)</span>
                            </div>
                        </div>

                        {{-- Bottom inference info --}}
                        <div class="px-1 text-center border-t border-white/5 pt-1">
                            <span class="text-[8px] font-mono" style="color: var(--color-text-muted);">TensorFlow Lite · MobileNetV2</span>
                        </div>
                    </div>

                    {{-- Badges on mockup preview --}}
                    <div class="absolute top-2.5 left-2.5">
                        <span class="badge badge-purple text-[10px]">Mobile & ML</span>
                    </div>
                    <div class="absolute top-2.5 right-2.5">
                        <span class="text-[9px] tracking-wider uppercase px-2 py-0.5 rounded border border-white/10 bg-black/50"
                            style="color: var(--color-text-muted);">Mockup Preview</span>
                    </div>
                </div>

                {{-- Category & Date Row --}}
                <div class="min-h-[1.75rem] mb-2.5 flex items-center justify-between gap-2">
                    <span class="badge badge-purple truncate max-w-[75%]">Mobile Application / Machine Learning</span>
                    <span class="text-[11px] font-mono shrink-0" style="color: var(--color-text-muted);">2024</span>
                </div>

                {{-- Title --}}
                <h3
                    class="text-lg sm:text-xl font-bold leading-snug tracking-tight mb-2 min-h-[3.25rem] sm:min-h-[3.5rem] line-clamp-2 group-hover:text-blue-400 transition-colors"
                    style="color: var(--color-text-primary);"
                >
                    CattleAI — Cattle Disease Detection
                </h3>

                {{-- Description --}}
                <p class="text-sm leading-relaxed mb-4 min-h-[5.5rem] line-clamp-4" style="color: var(--color-text-secondary);">
                    An Android application designed to help farmers identify cattle diseases through image-based detection and classification.
                </p>

                {{-- Contribution Highlight --}}
                <div class="mb-4 p-3 rounded-lg border text-xs min-h-[4.75rem] flex flex-col justify-center" style="background: rgba(37,99,235,0.06); border-color: rgba(37,99,235,0.18);">
                    <span class="font-semibold block mb-1" style="color: var(--color-accent-blue-light);">My Contribution:</span>
                    <span class="line-clamp-2 leading-relaxed" style="color: var(--color-text-secondary);">Mobile application development and machine learning model integration.</span>
                </div>

                {{-- Technologies --}}
                <div class="flex flex-wrap items-start content-start gap-1.5 mb-5 min-h-[3.75rem]">
                    @foreach(['Flutter', 'Dart', 'YOLOv8', 'MobileNetV2', 'TensorFlow Lite', 'Firebase'] as $tech)
                        <span class="badge badge-neutral text-xs">{{ $tech }}</span>
                    @endforeach
                </div>

                {{-- Card Actions --}}
                <div class="flex items-center gap-2.5 pt-3.5 border-t mt-auto" style="border-color: var(--color-border-subtle);">
                    <button
                        type="button"
                        data-project-modal="cattleai"
                        class="btn btn-primary text-xs py-2 px-4 flex-1 inline-flex items-center justify-center gap-1.5"
                    >
                        <span>View Details</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <a
                        href="https://github.com/mahadivta"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline text-xs py-2 px-3 inline-flex items-center gap-1.5"
                        title="Repository on GitHub"
                        aria-label="CattleAI repository on GitHub"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        <span>GitHub</span>
                    </a>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 PROJECT 2: Senaraya — Guitar Store Website
            ══════════════════════════════════════════════ --}}
            <div
                class="reveal rounded-2xl border p-5 sm:p-6 card-hover flex flex-col h-full relative group"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
            >
                {{-- Preview Mockup --}}
                <div
                    class="relative w-full aspect-[16/10] rounded-xl overflow-hidden mb-5 border flex items-center justify-center p-3 select-none"
                    style="background: linear-gradient(145deg, #091326 0%, #0e1e3b 100%); border-color: var(--color-border-subtle);"
                >
                    {{-- Ambient glow behind mockup --}}
                    <div class="absolute inset-0 opacity-20 pointer-events-none"
                        style="background: radial-gradient(circle at 50% 40%, rgba(37,99,235,0.4) 0%, transparent 70%);"></div>

                    {{-- Illustrative Browser Window Mockup --}}
                    <div
                        class="w-full max-w-[270px] h-full rounded-xl border border-white/10 overflow-hidden flex flex-col justify-between shadow-2xl transition-transform duration-500 group-hover:scale-105"
                        style="background: #080D1A;"
                    >
                        {{-- Browser chrome bar --}}
                        <div class="flex items-center gap-1.5 px-3 py-1.5 border-b border-white/10" style="background: #0c1424;">
                            <span class="w-2 h-2 rounded-full bg-rose-500/80"></span>
                            <span class="w-2 h-2 rounded-full bg-amber-500/80"></span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500/80"></span>
                            <div class="ml-2 flex-1 rounded bg-white/5 px-2 py-0.5 text-[8px] font-mono truncate flex items-center gap-1"
                                style="color: var(--color-text-muted);">
                                <svg class="w-2.5 h-2.5 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                                <span>mahadivta.my.id</span>
                            </div>
                        </div>

                        {{-- Storefront preview body --}}
                        <div class="p-3 flex-1 flex flex-col justify-between">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-extrabold tracking-wide text-white">SENARAYA</span>
                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-blue-500/20 text-blue-300 font-mono">GUITAR SHOP</span>
                            </div>

                            {{-- Guitar product card preview --}}
                            <div class="my-1.5 p-2 rounded-lg border border-white/5 flex items-center gap-2.5" style="background: rgba(255,255,255,0.03);">
                                {{-- Guitar vector icon --}}
                                <div class="w-8 h-8 rounded-md flex items-center justify-center flex-shrink-0"
                                    style="background: rgba(37,99,235,0.15); border: 1px solid rgba(37,99,235,0.25);">
                                    <svg class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[9px] font-semibold text-white truncate">Electric & Acoustic Pro</div>
                                    <div class="text-[8px]" style="color: var(--color-accent-blue-light);">Rp 2.450.000</div>
                                </div>
                            </div>

                            {{-- Midtrans payment indicator --}}
                            <div class="flex items-center justify-between text-[8px] pt-1 border-t border-white/5" style="color: var(--color-text-muted);">
                                <span>Midtrans Gateway</span>
                                <span class="text-emerald-400 font-medium">● Instant Checkout</span>
                            </div>
                        </div>
                    </div>

                    {{-- Badges on mockup preview --}}
                    <div class="absolute top-2.5 left-2.5">
                        <span class="badge badge-blue text-[10px]">Web & E-Commerce</span>
                    </div>
                    <div class="absolute top-2.5 right-2.5">
                        <span class="text-[9px] tracking-wider uppercase px-2 py-0.5 rounded border border-white/10 bg-black/50"
                            style="color: var(--color-text-muted);">Live Project</span>
                    </div>
                </div>

                {{-- Category & Date Row --}}
                <div class="min-h-[1.75rem] mb-2.5 flex items-center justify-between gap-2">
                    <span class="badge badge-blue truncate max-w-[75%]">Web Development / E-Commerce</span>
                    <span class="text-[11px] font-mono shrink-0" style="color: var(--color-text-muted);">2024</span>
                </div>

                {{-- Title --}}
                <h3
                    class="text-lg sm:text-xl font-bold leading-snug tracking-tight mb-2 min-h-[3.25rem] sm:min-h-[3.5rem] line-clamp-2 group-hover:text-blue-400 transition-colors"
                    style="color: var(--color-text-primary);"
                >
                    Senaraya — Guitar Store Website
                </h3>

                {{-- Description --}}
                <p class="text-sm leading-relaxed mb-4 min-h-[5.5rem] line-clamp-4" style="color: var(--color-text-secondary);">
                    A Laravel-based guitar store website designed to provide users with a convenient online shopping experience.
                </p>

                {{-- Contribution Highlight --}}
                <div class="mb-4 p-3 rounded-lg border text-xs min-h-[4.75rem] flex flex-col justify-center" style="background: rgba(139,92,246,0.06); border-color: rgba(139,92,246,0.18);">
                    <span class="font-semibold block mb-1" style="color: var(--color-accent-purple-light);">My Contribution:</span>
                    <span class="line-clamp-2 leading-relaxed" style="color: var(--color-text-secondary);">Web development, interface implementation, and payment gateway integration.</span>
                </div>

                {{-- Technologies --}}
                <div class="flex flex-wrap items-start content-start gap-1.5 mb-5 min-h-[3.75rem]">
                    @foreach(['Laravel', 'PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'Midtrans'] as $tech)
                        <span class="badge badge-neutral text-xs">{{ $tech }}</span>
                    @endforeach
                </div>

                {{-- Card Actions --}}
                <div class="flex items-center gap-2.5 pt-3.5 border-t mt-auto" style="border-color: var(--color-border-subtle);">
                    <a
                        href="https://mahadivta.my.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary text-xs py-2 px-3.5 flex-1 inline-flex items-center justify-center gap-1.5"
                        aria-label="Visit Senaraya live website"
                    >
                        <span>Visit Website</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    <button
                        type="button"
                        data-project-modal="senaraya"
                        class="btn btn-outline text-xs py-2 px-3.5 inline-flex items-center justify-center gap-1"
                    >
                        View Details
                    </button>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 PROJECT 3: More Projects Coming Soon
            ══════════════════════════════════════════════ --}}
            <div
                class="reveal rounded-2xl border p-5 sm:p-6 card-hover flex flex-col h-full relative group md:col-span-2 lg:col-span-1"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
            >
                {{-- Preview Mockup --}}
                <div
                    class="relative w-full aspect-[16/10] rounded-xl overflow-hidden mb-5 border border-dashed flex items-center justify-center p-4 select-none"
                    style="background: linear-gradient(145deg, #090e1c 0%, #0d1629 100%); border-color: rgba(255, 255, 255, 0.12);"
                >
                    {{-- Ambient background light --}}
                    <div class="absolute inset-0 opacity-15 pointer-events-none"
                        style="background: radial-gradient(circle at 50% 50%, rgba(37,99,235,0.4) 0%, transparent 70%);"></div>

                    {{-- Workspace / Blueprint Mockup --}}
                    <div class="w-full max-w-[270px] h-full flex flex-col justify-between items-center text-center p-2 transition-transform duration-500 group-hover:scale-105">
                        {{-- Top status indicator --}}
                        <div class="w-full flex items-center justify-between text-[9px] font-mono px-1" style="color: var(--color-text-muted);">
                            <span>dev/workspace</span>
                            <span class="inline-flex items-center gap-1 text-blue-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                In Active Build
                            </span>
                        </div>

                        {{-- Center icon and motif --}}
                        <div class="my-auto py-1">
                            <div
                                class="w-12 h-12 mx-auto rounded-2xl flex items-center justify-center mb-2 shadow-lg"
                                style="background: rgba(37,99,235,0.12); border: 1px solid rgba(37,99,235,0.3);"
                            >
                                <svg class="w-6 h-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white block">Next Project Pipeline</span>
                            <span class="text-[9px]" style="color: var(--color-text-muted);">Web & Mobile Applications</span>
                        </div>

                        {{-- Code preview footer --}}
                        <div class="w-full px-2 py-1 rounded bg-black/40 border border-white/5 font-mono text-[8px] truncate" style="color: var(--color-text-muted);">
                            <span class="text-blue-400">const</span> status = <span class="text-emerald-400">'coming-soon'</span>;
                        </div>
                    </div>

                    {{-- Badges on mockup preview --}}
                    <div class="absolute top-2.5 left-2.5">
                        <span class="badge badge-neutral text-[10px]">Academic & Personal</span>
                    </div>
                    <div class="absolute top-2.5 right-2.5">
                        <span class="text-[9px] tracking-wider uppercase px-2 py-0.5 rounded border border-blue-500/30 bg-blue-500/10 text-blue-300">
                            In Progress
                        </span>
                    </div>
                </div>

                {{-- Category & Date Row --}}
                <div class="min-h-[1.75rem] mb-2.5 flex items-center justify-between gap-2">
                    <span class="badge badge-neutral truncate max-w-[75%]">Academic &amp; Personal Projects</span>
                    <span class="text-[11px] font-mono shrink-0" style="color: var(--color-text-muted);">Ongoing</span>
                </div>

                {{-- Title --}}
                <h3
                    class="text-lg sm:text-xl font-bold leading-snug tracking-tight mb-2 min-h-[3.25rem] sm:min-h-[3.5rem] line-clamp-2 group-hover:text-blue-400 transition-colors"
                    style="color: var(--color-text-primary);"
                >
                    More Projects Coming Soon
                </h3>

                {{-- Description --}}
                <p class="text-sm leading-relaxed mb-4 min-h-[5.5rem] line-clamp-4" style="color: var(--color-text-secondary);">
                    Currently developing and exploring new web and mobile applications focusing on clean frontend architectures, modern UI components, and practical digital solutions.
                </p>

                {{-- Focus Area Box --}}
                <div class="mb-4 p-3 rounded-lg border text-xs min-h-[4.75rem] flex flex-col justify-center" style="background: rgba(255,255,255,0.03); border-color: var(--color-border-subtle);">
                    <span class="font-semibold block mb-1" style="color: var(--color-text-primary);">Focus Area:</span>
                    <span class="line-clamp-2 leading-relaxed" style="color: var(--color-text-secondary);">Modern web architectures, responsive front-end design, and API integrations.</span>
                </div>

                {{-- Technology Tags --}}
                <div class="flex flex-wrap items-start content-start gap-1.5 mb-5 min-h-[3.75rem]">
                    @foreach(['Full-Stack', 'Front-End', 'API Integration', 'Modern UI'] as $tag)
                        <span class="badge badge-neutral text-xs">{{ $tag }}</span>
                    @endforeach
                </div>

                {{-- Card Actions --}}
                <div class="flex items-center gap-2.5 pt-3.5 border-t mt-auto" style="border-color: var(--color-border-subtle);">
                    <a
                        href="https://github.com/mahadivta"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline text-xs py-2 px-3.5 flex-1 inline-flex items-center justify-center gap-1.5"
                        aria-label="Explore GitHub profile for upcoming repositories"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        <span>Explore GitHub</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════
         PROJECT DETAIL MODAL (Accessible Dialog)
    ══════════════════════════════════════════════ --}}
    <div
        id="project-detail-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 opacity-0 pointer-events-none transition-opacity duration-300"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-title"
    >
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" id="modal-backdrop" aria-hidden="true"></div>

        {{-- Modal Box --}}
        <div
            id="modal-box"
            class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl border p-6 sm:p-8 shadow-2xl transition-transform duration-300 transform scale-95 z-10"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
        >
            {{-- Close Button --}}
            <button
                type="button"
                id="modal-close-btn"
                class="absolute top-5 right-5 w-9 h-9 rounded-lg flex items-center justify-center border transition-colors cursor-pointer"
                style="background: var(--color-bg-elevated); border-color: var(--color-border-subtle); color: var(--color-text-secondary);"
                aria-label="Close project details"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            {{-- Category badge --}}
            <div class="mb-3">
                <span id="modal-category" class="badge badge-blue"></span>
            </div>

            {{-- Project Title --}}
            <h3 id="modal-title" class="text-xl sm:text-2xl font-bold tracking-tight mb-4 pr-8" style="color: var(--color-text-primary);">
            </h3>

            {{-- Overview Description --}}
            <div class="mb-5">
                <h4 class="text-xs font-semibold uppercase tracking-wider mb-1.5" style="color: var(--color-text-muted);">Overview</h4>
                <p id="modal-description" class="text-sm leading-relaxed" style="color: var(--color-text-secondary);"></p>
            </div>

            {{-- Contribution --}}
            <div class="mb-5 p-4 rounded-xl border text-sm" style="background: rgba(37,99,235,0.06); border-color: rgba(37,99,235,0.18);">
                <h4 class="font-semibold mb-1" style="color: var(--color-accent-blue-light);">My Contribution</h4>
                <p id="modal-contribution" class="leading-relaxed" style="color: var(--color-text-secondary);"></p>
            </div>

            {{-- Highlights --}}
            <div class="mb-5">
                <h4 class="text-xs font-semibold uppercase tracking-wider mb-2.5" style="color: var(--color-text-muted);">Key Highlights & Features</h4>
                <ul id="modal-highlights-list" class="space-y-2"></ul>
            </div>

            {{-- Technologies Used --}}
            <div class="mb-6">
                <h4 class="text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--color-text-muted);">Technologies Used</h4>
                <div id="modal-tech-list" class="flex flex-wrap gap-1.5"></div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 pt-4 border-t" style="border-color: var(--color-border-subtle);">
                <a
                    id="modal-live-link"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-primary text-xs py-2.5 px-4 inline-flex items-center gap-1.5 hidden"
                >
                    <span>Visit Live Website</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
                <a
                    id="modal-github-link"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-outline text-xs py-2.5 px-4 inline-flex items-center gap-1.5 hidden"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    <span>View Repository</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Projects Data JSON for detail modal --}}
    <script id="projects-data" type="application/json">
    {
        "cattleai": {
            "title": "CattleAI — Cattle Disease Detection",
            "category": "Mobile Application / Machine Learning",
            "badgeClass": "badge-purple",
            "description": "An Android application designed to help farmers identify cattle diseases through image-based detection and classification.",
            "contribution": "Mobile application development and machine learning model integration.",
            "highlights": [
                "On-device real-time image detection and classification using TensorFlow Lite.",
                "Integration of deep learning architectures (YOLOv8 & MobileNetV2) for livestock disease detection.",
                "Cross-platform mobile user interface developed with Flutter & Dart.",
                "Cloud data storage and model synchronization powered by Firebase."
            ],
            "technologies": ["Flutter", "Dart", "YOLOv8", "MobileNetV2", "TensorFlow Lite", "Firebase"],
            "liveUrl": null,
            "githubUrl": "https://github.com/mahadivta"
        },
        "senaraya": {
            "title": "Senaraya — Guitar Store Website",
            "category": "Web Development / E-Commerce",
            "badgeClass": "badge-blue",
            "description": "A Laravel-based guitar store website designed to provide users with a convenient online shopping experience.",
            "contribution": "Web development, interface implementation, and payment gateway integration.",
            "highlights": [
                "Full e-commerce customer journey from product catalog browsing to checkout.",
                "Secure automated payment gateway integration powered by Midtrans.",
                "Clean, responsive front-end interface built with Laravel Blade, HTML, CSS, and JavaScript.",
                "Relational database design and query handling with MySQL."
            ],
            "technologies": ["Laravel", "PHP", "MySQL", "JavaScript", "HTML", "CSS", "Midtrans"],
            "liveUrl": "https://mahadivta.my.id",
            "githubUrl": "https://github.com/mahadivta"
        }
    }
    </script>
</section>
