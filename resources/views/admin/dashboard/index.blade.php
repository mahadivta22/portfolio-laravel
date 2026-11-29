@extends('admin.layouts.app')

@section('title', 'Dashboard Overview')
@section('page_title', 'Overview')

@section('content')
<div class="space-y-6 sm:space-y-8">

    {{-- ========================================================
         SECTION 1: WELCOME BANNER CARD
         ======================================================== --}}
    <section class="relative rounded-3xl border p-6 sm:p-8 overflow-hidden"
        style="background: linear-gradient(135deg, rgba(16, 24, 43, 0.95) 0%, rgba(11, 18, 34, 0.95) 100%); border-color: var(--color-border-subtle);">
        
        {{-- Ambient decorative background glow --}}
        <div class="absolute -right-16 -top-16 w-72 h-72 rounded-full blur-3xl opacity-20 pointer-events-none"
            style="background: radial-gradient(circle, rgba(37,99,235,0.7) 0%, transparent 70%);"></div>
        <div class="absolute -right-8 -bottom-16 w-72 h-72 rounded-full blur-3xl opacity-15 pointer-events-none"
            style="background: radial-gradient(circle, rgba(139,92,246,0.7) 0%, transparent 70%);"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            {{-- Welcome Text --}}
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border text-xs font-semibold"
                    style="background: rgba(37, 99, 235, 0.1); border-color: rgba(37, 99, 235, 0.25); color: #60A5FA;">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                    <span>Admin Control Center</span>
                </div>
                
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">
                    Welcome Back, <span class="gradient-text">{{ Auth::user()->name ?? 'Administrator' }}</span>!
                </h1>
                
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Here's what's happening with your portfolio today. All administrative services and security policies are active and operational.
                </p>
            </div>

            {{-- System Status & Quick Date Badges --}}
            <div class="flex flex-wrap lg:flex-col items-start lg:items-end gap-2.5 flex-shrink-0">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs font-medium text-slate-300"
                    style="background: var(--color-bg-surface); border-color: var(--color-border-subtle);">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                    </svg>
                    <span>{{ now()->format('l, d F Y') }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-mono text-slate-400"
                        style="background: rgba(255, 255, 255, 0.03); border-color: var(--color-border-subtle);" title="PHP Version">
                        <span class="text-blue-400 font-bold">PHP</span> {{ PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-mono text-slate-400"
                        style="background: rgba(255, 255, 255, 0.03); border-color: var(--color-border-subtle);" title="Laravel Framework Version">
                        <span class="text-rose-400 font-bold">Laravel</span> v{{ Illuminate\Foundation\Application::VERSION }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-mono text-slate-400"
                        style="background: rgba(255, 255, 255, 0.03); border-color: var(--color-border-subtle);" title="Database Engine">
                        <span class="text-emerald-400 font-bold">MySQL</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         SECTION 2: SUMMARY STATISTICS GRID
         ======================================================== --}}
    <section aria-labelledby="stats-heading">
        <div class="flex items-center justify-between mb-4">
            <h2 id="stats-heading" class="text-sm font-bold uppercase tracking-wider text-slate-400 font-mono">
                Portfolio Metrics
            </h2>
            <span class="text-[11px] text-slate-500 font-medium">
                Live database synchronization
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            @foreach ($stats as $key => $stat)
                <x-admin.stat-card
                    :title="$stat['title']"
                    :count="$stat['count']"
                    :status="$stat['status']"
                    :icon="$stat['icon']"
                    :accent="$stat['accent']"
                />
            @endforeach
        </div>
    </section>

    {{-- ========================================================
         SECTION 3: RECENT ACTIVITIES & QUICK ACTIONS
         ======================================================== --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        {{-- LEFT COLUMN: Recent Activity (8 cols) --}}
        <div class="lg:col-span-8 space-y-4">
            <div class="rounded-3xl border p-5 sm:p-6"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                
                {{-- Card Header & Filter Pills --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-5 border-b border-white/5">
                    <div>
                        <h2 class="text-base font-bold text-white tracking-tight flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Recent Activities</span>
                        </h2>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Audit trail and content update stream
                        </p>
                    </div>

                    {{-- Activity Category Filter (UI mockup for Phase 3) --}}
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl border border-white/5 bg-slate-900/60 text-xs">
                        <button type="button" class="px-2.5 py-1 rounded-lg text-white font-medium bg-blue-600 shadow-xs">
                            All
                        </button>
                        <button type="button" class="px-2.5 py-1 rounded-lg text-slate-400 hover:text-white transition-colors">
                            Projects
                        </button>
                        <button type="button" class="px-2.5 py-1 rounded-lg text-slate-400 hover:text-white transition-colors">
                            Auth
                        </button>
                    </div>
                </div>

                {{-- Activity Stream or Empty State --}}
                <div class="py-4">
                    @if (!empty($recentActivities))
                        <div class="divide-y" style="divide-color: var(--color-border-subtle);">
                            @foreach ($recentActivities as $activity)
                                <a href="{{ $activity['url'] }}"
                                    class="flex items-center justify-between gap-4 py-3.5 px-2 rounded-xl hover:bg-white/[0.03] transition-colors no-underline group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider font-mono flex-shrink-0"
                                            style="background: rgba(37,99,235,0.14); color: #60A5FA; border: 1px solid rgba(37,99,235,0.25);">
                                            {{ $activity['type'] }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm font-semibold text-white group-hover:text-blue-400 transition-colors truncate">
                                                {{ $activity['title'] }}
                                            </p>
                                            <p class="text-[11px] text-slate-400 truncate mt-0.5">
                                                {{ $activity['subtitle'] }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-mono text-slate-500 flex-shrink-0">
                                        {{ $activity['timestamp']?->diffForHumans() ?? '—' }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        {{-- Elegant Empty State (Accurate to current development state) --}}
                        <div class="py-12 px-4 text-center flex flex-col items-center justify-center max-w-md mx-auto">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center border mb-4 shadow-inner"
                                style="background: rgba(37,99,235,0.08); border-color: rgba(37,99,235,0.2);">
                                <svg class="w-7 h-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                            </div>
                            
                            <h3 class="text-sm font-bold text-white mb-1.5">
                                No Activities Recorded Yet
                            </h3>
                            
                            <p class="text-xs text-slate-400 leading-relaxed mb-4">
                                Activity tracking is fully initialized. Real-time logging of project updates, skill management, and incoming inquiries will activate upon CRUD implementation in Phase 3.
                            </p>

                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border text-[11px] font-mono text-slate-400"
                                style="background: rgba(255, 255, 255, 0.02); border-color: var(--color-border-subtle);">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>Activity Audit System: Ready</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Quick Actions & Roadmap (4 cols) --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Quick Actions Card --}}
            <div class="rounded-3xl border p-5 sm:p-6"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                
                <div class="mb-4">
                    <h2 class="text-base font-bold text-white tracking-tight flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                        </svg>
                        <span>Quick Actions</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Shortcuts to key management tasks
                    </p>
                </div>

                <div class="space-y-2.5">
                    {{-- Active Action: View Public Portfolio --}}
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full flex items-center justify-between p-3 rounded-2xl border text-xs font-semibold text-white transition-all duration-200 group"
                        style="background: rgba(37,99,235,0.1); border-color: rgba(37,99,235,0.3);"
                        onmouseover="this.style.background='rgba(37,99,235,0.18)';"
                        onmouseout="this.style.background='rgba(37,99,235,0.1)';"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-blue-600/30 text-blue-400 group-hover:scale-105 transition-transform">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                </svg>
                            </div>
                            <span>View Live Portfolio</span>
                        </div>
                        <span class="text-blue-400 group-hover:translate-x-0.5 transition-transform font-mono text-[11px]">
                            Visit ↗
                        </span>
                    </a>

                    {{-- Active Action: Add New Project --}}
                    <a
                        href="{{ route('admin.projects.create') }}"
                        class="w-full flex items-center justify-between p-3 rounded-2xl border text-xs font-semibold text-white transition-all duration-200 group hover:bg-white/[0.04]"
                        style="background: rgba(255,255,255,0.02); border-color: var(--color-border-default);"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-blue-500/15 text-blue-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </div>
                            <span>Add New Project</span>
                        </div>
                        <span class="text-blue-400 group-hover:translate-x-0.5 transition-transform font-mono text-[11px]">
                            Create →
                        </span>
                    </a>

                    {{-- Active Action: Add New Certificate --}}
                    <a
                        href="{{ route('admin.certificates.create') }}"
                        class="w-full flex items-center justify-between p-3 rounded-2xl border text-xs font-semibold text-white transition-all duration-200 group hover:bg-white/[0.04]"
                        style="background: rgba(255,255,255,0.02); border-color: var(--color-border-default);"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-amber-500/15 text-amber-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </div>
                            <span>Add Certificate</span>
                        </div>
                        <span class="text-amber-400 group-hover:translate-x-0.5 transition-transform font-mono text-[11px]">
                            Upload →
                        </span>
                    </a>

                    {{-- Active Action: Messages Inbox --}}
                    <a
                        href="{{ route('admin.messages.index') }}"
                        class="w-full flex items-center justify-between p-3 rounded-2xl border text-xs font-semibold text-white transition-all duration-200 group hover:bg-white/[0.04]"
                        style="background: rgba(255,255,255,0.02); border-color: var(--color-border-default);"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-emerald-500/15 text-emerald-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75"/>
                                </svg>
                            </div>
                            <span>Messages Inbox</span>
                        </div>
                        <span class="text-emerald-400 font-mono text-[11px]">
                            {{ ($unreadMessagesCount ?? 0) > 0 ? $unreadMessagesCount . ' unread' : 'Open →' }}
                        </span>
                    </a>

                    {{-- Disabled Action: Add Skill (Phase 3) --}}
                    <div
                        class="w-full flex items-center justify-between p-3 rounded-2xl border text-xs font-medium text-slate-500 cursor-not-allowed select-none opacity-60"
                        style="background: rgba(255,255,255,0.02); border-color: var(--color-border-subtle);"
                        title="Skill creation will be enabled in Phase 3"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-white/5 text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </div>
                            <span>Add New Skill</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded font-mono border border-white/5 bg-white/5 text-slate-400">
                            Phase 3
                        </span>
                    </div>

                    {{-- Disabled Action: Add Experience (Phase 3) --}}
                    <div
                        class="w-full flex items-center justify-between p-3 rounded-2xl border text-xs font-medium text-slate-500 cursor-not-allowed select-none opacity-60"
                        style="background: rgba(255,255,255,0.02); border-color: var(--color-border-subtle);"
                        title="Experience entry creation will be enabled in Phase 3"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-white/5 text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </div>
                            <span>Add Experience Entry</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded font-mono border border-white/5 bg-white/5 text-slate-400">
                            Phase 3
                        </span>
                    </div>
                </div>
            </div>

            {{-- Roadmap Progress Card --}}
            <div class="rounded-3xl border p-5 sm:p-6"
                style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono mb-3">
                    Development Roadmap
                </h3>

                <div class="space-y-3">
                    {{-- Phase 1 --}}
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white">Phase 1: Foundation & Docs</p>
                            <p class="text-[11px] text-slate-400">System specs, architecture & database config</p>
                        </div>
                    </div>

                    {{-- Phase 2 --}}
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white">Phase 2: UI & Authentication</p>
                            <p class="text-[11px] text-slate-400">Home page, admin auth, dashboard foundation</p>
                        </div>
                    </div>

                    {{-- Phase 3 --}}
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center bg-blue-500/20 text-blue-400 border border-blue-500/30 flex-shrink-0 mt-0.5 animate-pulse">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-blue-400">Phase 3: Dynamic CMS (Next)</p>
                            <p class="text-[11px] text-slate-400">CRUD for projects, skills, education, & messages</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section>

</div>
@endsection
