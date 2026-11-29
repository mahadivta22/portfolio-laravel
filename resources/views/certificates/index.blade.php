<x-layout.app title="Certificates — Maha Divta Sembiring">
    <section class="relative pt-28 pb-20 lg:pt-32 lg:pb-24 overflow-hidden min-h-screen" aria-label="Certificates showcase">
        {{-- Ambient Background Glow --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-20 -left-48 w-96 h-96 rounded-full blur-3xl opacity-10"
                style="background: radial-gradient(circle, rgba(37,99,235,0.45) 0%, transparent 70%);"></div>
            <div class="absolute bottom-20 -right-48 w-96 h-96 rounded-full blur-3xl opacity-10"
                style="background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);"></div>
        </div>

        <div class="container-portfolio relative z-10 space-y-10">
            {{-- Breadcrumb / Back Link --}}
            <div>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Back to Portfolio</span>
                </a>
            </div>

            {{-- Section Heading --}}
            <x-ui.section-heading
                eyebrow="CREDENTIALS &amp; ACHIEVEMENTS"
                title="Certificates &amp; Training"
                subtitle="Verified certifications, technical courses, and professional achievements."
            />

            {{-- Search & Issuer Filter --}}
            <form method="GET" action="{{ route('certificates.index') }}"
                class="rounded-2xl border p-4 sm:p-5"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search certificates by title or issuer..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                            style="background: var(--color-bg-base); border-color: var(--color-border-default);"
                        >
                    </div>

                    @if($issuers->isNotEmpty())
                        <select
                            name="issuer"
                            class="px-3.5 py-2.5 rounded-xl border text-sm text-slate-300 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                            style="background: var(--color-bg-base); border-color: var(--color-border-default);"
                        >
                            <option value="">All Issuers</option>
                            @foreach($issuers as $issuer)
                                <option value="{{ $issuer }}" {{ request('issuer') === $issuer ? 'selected' : '' }}>
                                    {{ $issuer }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition-opacity hover:opacity-90 flex-shrink-0"
                        style="background: var(--gradient-primary);">
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'issuer']) && (request('search') || request('issuer')))
                        <a href="{{ route('certificates.index') }}"
                            class="px-4 py-2.5 rounded-xl border text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors flex items-center justify-center flex-shrink-0"
                            style="border-color: var(--color-border-default);">
                            Clear
                        </a>
                    @endif
                </div>
            </form>

            {{-- Certificates Grid --}}
            @if($certificates->isEmpty())
                <div class="rounded-2xl border py-20 px-6 text-center flex flex-col items-center justify-center"
                    style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center border mb-4"
                        style="background: rgba(37,99,235,0.08); border-color: rgba(37,99,235,0.2);">
                        <svg class="w-8 h-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-1.5">No certificates available</h3>
                    <p class="text-sm text-slate-400 max-w-md">
                        @if(request()->hasAny(['search', 'issuer']) && (request('search') || request('issuer')))
                            No published certificates matched your search criteria. Try clearing the filters.
                        @else
                            Published certificates will appear here once added from the admin dashboard.
                        @endif
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($certificates as $cert)
                        <article class="rounded-2xl border overflow-hidden flex flex-col card-hover group"
                            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                            {{-- Preview Image --}}
                            <a href="{{ route('certificates.show', $cert) }}"
                                class="relative block aspect-[16/10] overflow-hidden border-b"
                                style="background: linear-gradient(145deg, #0A1124 0%, #111A36 100%); border-color: var(--color-border-subtle);">
                                @if($cert->certificate_image_url)
                                    <img
                                        src="{{ $cert->certificate_image_url }}"
                                        alt="{{ $cert->title }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center border mb-3"
                                            style="background: rgba(245,158,11,0.1); border-color: rgba(245,158,11,0.25);">
                                            <svg class="w-7 h-7 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9"/>
                                            </svg>
                                        </div>
                                        <span class="text-xs font-mono text-slate-400">{{ $cert->issuer }}</span>
                                    </div>
                                @endif
                            </a>

                            {{-- Card Body --}}
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="px-2.5 py-0.5 rounded-full font-semibold"
                                            style="background: rgba(37,99,235,0.12); color: #60A5FA; border: 1px solid rgba(37,99,235,0.25);">
                                            {{ $cert->issuer }}
                                        </span>
                                        <span class="text-slate-400 font-mono text-[11px]">
                                            {{ $cert->formatted_issue_date }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-bold text-white leading-snug group-hover:text-blue-400 transition-colors">
                                        <a href="{{ route('certificates.show', $cert) }}" class="no-underline text-inherit">
                                            {{ $cert->title }}
                                        </a>
                                    </h3>

                                    @if($cert->description)
                                        <p class="text-xs text-slate-400 leading-relaxed line-clamp-3">
                                            {{ $cert->description }}
                                        </p>
                                    @endif
                                </div>

                                {{-- Card Footer Actions --}}
                                <div class="pt-4 border-t flex flex-wrap items-center justify-between gap-2"
                                    style="border-color: var(--color-border-subtle);">
                                    <a href="{{ route('certificates.show', $cert) }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-400 hover:text-blue-300 transition-colors">
                                        <span>View Details</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                        </svg>
                                    </a>

                                    <div class="flex items-center gap-2">
                                        @if($cert->credential_url)
                                            <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener noreferrer"
                                                class="px-2.5 py-1 rounded-lg border text-[11px] font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors"
                                                style="border-color: var(--color-border-default);">
                                                Verify ↗
                                            </a>
                                        @endif

                                        @if($cert->certificate_file_url)
                                            <a href="{{ $cert->certificate_file_url }}" target="_blank" rel="noopener noreferrer"
                                                class="px-2.5 py-1 rounded-lg border text-[11px] font-semibold text-purple-300 hover:text-white transition-colors"
                                                style="background: rgba(139,92,246,0.12); border-color: rgba(139,92,246,0.3);">
                                                PDF
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($certificates->hasPages())
                    <div class="pt-4">
                        {{ $certificates->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layout.app>
