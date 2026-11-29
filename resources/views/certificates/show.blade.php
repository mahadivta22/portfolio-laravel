<x-layout.app :title="$certificate->title . ' — Certificates'">
    <section class="relative pt-28 pb-20 lg:pt-32 lg:pb-24 overflow-hidden min-h-screen" aria-label="Certificate detail">
        {{-- Ambient Background Glow --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-16 -right-48 w-96 h-96 rounded-full blur-3xl opacity-10"
                style="background: radial-gradient(circle, rgba(37,99,235,0.45) 0%, transparent 70%);"></div>
            <div class="absolute bottom-24 -left-48 w-96 h-96 rounded-full blur-3xl opacity-10"
                style="background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);"></div>
        </div>

        <div class="container-portfolio relative z-10 max-w-5xl space-y-10">
            {{-- Back Navigation --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('certificates.index') }}"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>All Certificates</span>
                </a>
                <a href="{{ route('home') }}"
                    class="text-xs font-medium text-slate-500 hover:text-slate-300 transition-colors">
                    Back to Home
                </a>
            </div>

            {{-- Certificate Detail Card --}}
            <div class="rounded-3xl border overflow-hidden"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">

                {{-- Certificate Image Hero --}}
                <div class="relative border-b flex items-center justify-center p-6 sm:p-10"
                    style="background: linear-gradient(145deg, #0A1124 0%, #111A36 100%); border-color: var(--color-border-subtle);">
                    @if($certificate->certificate_image_url)
                        <img
                            src="{{ $certificate->certificate_image_url }}"
                            alt="{{ $certificate->title }}"
                            class="max-h-[460px] w-auto rounded-2xl object-contain shadow-2xl border border-white/10"
                        >
                    @else
                        <div class="py-16 flex flex-col items-center justify-center text-center">
                            <div class="w-20 h-20 rounded-2xl flex items-center justify-center border mb-4"
                                style="background: rgba(245,158,11,0.1); border-color: rgba(245,158,11,0.25);">
                                <svg class="w-10 h-10 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-white">{{ $certificate->issuer }}</p>
                            <p class="text-xs text-slate-400 mt-1">Official Certificate Record</p>
                        </div>
                    @endif
                </div>

                {{-- Details Body --}}
                <div class="p-6 sm:p-8 lg:p-10 space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold"
                            style="background: rgba(37,99,235,0.12); color: #60A5FA; border: 1px solid rgba(37,99,235,0.25);">
                            {{ $certificate->issuer }}
                        </span>
                        <span class="text-xs font-mono text-slate-400">
                            Issued {{ $certificate->formatted_issue_date }}
                        </span>
                        @if($certificate->credential_id)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-mono text-slate-300 border"
                                style="background: var(--color-bg-base); border-color: var(--color-border-subtle);">
                                ID: {{ $certificate->credential_id }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        {{ $certificate->title }}
                    </h1>

                    @if($certificate->description)
                        <div class="text-sm sm:text-base text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $certificate->description }}
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    @if($certificate->credential_url || $certificate->certificate_file_url)
                        <div class="pt-4 border-t flex flex-wrap items-center gap-3"
                            style="border-color: var(--color-border-subtle);">
                            @if($certificate->credential_url)
                                <a href="{{ $certificate->credential_url }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition-opacity hover:opacity-90 shadow-md"
                                    style="background: var(--gradient-primary);">
                                    <span>Verify Credential</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                    </svg>
                                </a>
                            @endif

                            @if($certificate->certificate_file_url)
                                <a href="{{ $certificate->certificate_file_url }}" target="_blank" rel="noopener noreferrer" download
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border text-sm font-semibold text-purple-300 hover:text-white transition-colors"
                                    style="background: rgba(139,92,246,0.12); border-color: rgba(139,92,246,0.3);">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                    </svg>
                                    <span>Download PDF</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Related Certificates --}}
            @if($relatedCertificates->isNotEmpty())
                <div class="space-y-5 pt-4">
                    <h2 class="text-lg font-bold text-white">More from {{ $certificate->issuer }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($relatedCertificates as $related)
                            <a href="{{ route('certificates.show', $related) }}"
                                class="rounded-2xl border p-4 card-hover block no-underline group"
                                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                                <p class="text-[11px] font-mono text-slate-400 mb-1.5">{{ $related->formatted_issue_date }}</p>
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
