<x-layout.app :title="$project->title . ' — Projects'">
    <section class="relative pt-28 pb-20 lg:pt-32 lg:pb-24 overflow-hidden min-h-screen" aria-label="Project detail">
        {{-- Ambient Background Glow --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-16 -right-48 w-96 h-96 rounded-full blur-3xl opacity-10"
                style="background: radial-gradient(circle, rgba(37,99,235,0.45) 0%, transparent 70%);"></div>
            <div class="absolute bottom-24 -left-48 w-96 h-96 rounded-full blur-3xl opacity-10"
                style="background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);"></div>
        </div>

        <div class="container-portfolio relative z-10 max-w-5xl space-y-10">
            {{-- Navigation --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('projects.index') }}"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>All Projects</span>
                </a>
                <a href="{{ route('home') }}"
                    class="text-xs font-medium text-slate-500 hover:text-slate-300 transition-colors">
                    Back to Home
                </a>
            </div>

            {{-- Main Project Card --}}
            <div class="rounded-3xl border overflow-hidden"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">

                {{-- Hero Thumbnail --}}
                <div class="relative border-b flex items-center justify-center p-6 sm:p-10"
                    style="background: linear-gradient(145deg, #0A1124 0%, #111A36 100%); border-color: var(--color-border-subtle);">
                    @if($project->thumbnail_url)
                        <img
                            src="{{ $project->thumbnail_url }}"
                            alt="{{ $project->title }}"
                            class="max-h-[460px] w-auto rounded-2xl object-contain shadow-2xl border border-white/10"
                        >
                    @else
                        <div class="py-16 flex flex-col items-center justify-center text-center">
                            <div class="w-20 h-20 rounded-2xl flex items-center justify-center border mb-4"
                                style="background: rgba(37,99,235,0.1); border-color: rgba(37,99,235,0.25);">
                                <svg class="w-10 h-10 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-white">{{ $project->category }}</p>
                            @if($project->role)
                                <p class="text-xs text-slate-400 mt-1">{{ $project->role }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Project Details --}}
                <div class="p-6 sm:p-8 lg:p-10 space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold"
                            style="background: rgba(37,99,235,0.12); color: #60A5FA; border: 1px solid rgba(37,99,235,0.25);">
                            {{ $project->category }}
                        </span>
                        @if($project->featured)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold"
                                style="background: rgba(139,92,246,0.14); color: #A78BFA; border: 1px solid rgba(139,92,246,0.3);">
                                Featured Project
                            </span>
                        @endif
                        @if($project->project_date)
                            <span class="text-xs font-mono text-slate-400">{{ $project->project_date }}</span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        {{ $project->title }}
                    </h1>

                    @if($project->role)
                        <div class="rounded-xl border p-4 text-sm"
                            style="background: rgba(37,99,235,0.06); border-color: rgba(37,99,235,0.2);">
                            <span class="text-xs font-semibold uppercase tracking-wider text-blue-400 block mb-1">Role &amp; Contribution</span>
                            <p class="text-slate-200">{{ $project->role }}</p>
                        </div>
                    @endif

                    @if($project->short_description)
                        <p class="text-base text-slate-200 leading-relaxed font-medium">
                            {{ $project->short_description }}
                        </p>
                    @endif

                    @if($project->description)
                        <div class="text-sm sm:text-base text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $project->description }}
                        </div>
                    @endif

                    @if(!empty($project->technologies))
                        <div class="space-y-2.5">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 font-mono">
                                Technologies Used
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($project->technologies as $tech)
                                    <span class="badge badge-neutral text-xs">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($project->demo_url || $project->github_url)
                        <div class="pt-4 border-t flex flex-wrap items-center gap-3"
                            style="border-color: var(--color-border-subtle);">
                            @if($project->demo_url)
                                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition-opacity hover:opacity-90 shadow-md"
                                    style="background: var(--gradient-primary);">
                                    <span>Visit Live Demo</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                    </svg>
                                </a>
                            @endif

                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/5 transition-colors"
                                    style="border-color: var(--color-border-default);">
                                    <span>View Source Code</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Gallery Screenshots --}}
            @if($project->galleries->isNotEmpty())
                <div class="space-y-4">
                    <h2 class="text-lg font-bold text-white">Project Gallery</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($project->galleries as $gallery)
                            <div class="rounded-2xl border overflow-hidden"
                                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                                <img src="{{ $gallery->image_url }}"
                                    alt="{{ $gallery->caption ?? $project->title }}"
                                    class="w-full h-64 object-cover"
                                    loading="lazy">
                                @if($gallery->caption)
                                    <p class="px-4 py-3 text-xs text-slate-400">{{ $gallery->caption }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Related Projects --}}
            @if($relatedProjects->isNotEmpty())
                <div class="space-y-5 pt-4">
                    <h2 class="text-lg font-bold text-white">More Projects</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($relatedProjects as $related)
                            <a href="{{ route('projects.show', $related) }}"
                                class="rounded-2xl border p-4 card-hover block no-underline group"
                                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                                <p class="text-[11px] font-mono text-blue-400 mb-1.5">{{ $related->category }}</p>
                                <h3 class="text-sm font-bold text-white group-hover:text-blue-400 transition-colors line-clamp-2">
                                    {{ $related->title }}
                                </h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
