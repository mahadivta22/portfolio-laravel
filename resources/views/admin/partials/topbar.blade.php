{{--
    Admin Dashboard Topbar
    - Sticky header across admin pages
    - Breadcrumbs, status indicator, public site link, and admin profile dropdown
--}}

@php
    $adminUser = Auth::user();
    $initials = $adminUser ? strtoupper(substr($adminUser->name, 0, 2)) : 'AD';
@endphp

<header
    class="sticky top-0 z-30 h-16 border-b flex items-center justify-between px-4 sm:px-6 lg:px-8 backdrop-blur-md transition-colors"
    style="background: rgba(11, 18, 34, 0.85); border-color: var(--color-border-subtle);"
>
    {{-- Left: Mobile Toggle & Breadcrumb --}}
    <div class="flex items-center gap-3 sm:gap-4">
        {{-- Mobile Hamburger Button --}}
        <button
            type="button"
            id="admin-menu-toggle"
            class="lg:hidden p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500/50"
            aria-label="Open navigation drawer"
            aria-controls="admin-sidebar"
            aria-expanded="false"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>

        {{-- Breadcrumbs / Section Title --}}
        <div class="flex items-center gap-2 text-xs sm:text-sm">
            <span class="font-medium text-slate-400">Admin</span>
            <span class="text-slate-600">/</span>
            <span class="font-semibold text-white tracking-wide">
                @yield('page_title', 'Overview')
            </span>
        </div>
    </div>

    {{-- Right: Status, View Public Site, Profile Dropdown --}}
    <div class="flex items-center gap-3 sm:gap-4">
        {{-- Live Status Indicator --}}
        <div class="hidden sm:inline-flex items-center gap-2 px-2.5 py-1 rounded-full border text-[11px] font-medium"
            style="background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.25); color: #34D399;">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="tracking-wide">System Online</span>
        </div>

        {{-- View Public Site Button --}}
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-semibold text-slate-300 hover:text-white hover:border-slate-600 transition-all duration-200"
            style="background: var(--color-bg-surface); border-color: var(--color-border-subtle);"
            title="Open public portfolio in a new tab"
        >
            <span>Live Site</span>
            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
            </svg>
        </a>

        {{-- Vertical Divider --}}
        <div class="h-6 w-px bg-white/10 hidden sm:block"></div>

        {{-- Admin Profile Dropdown --}}
        <div class="relative" id="profile-dropdown-container">
            <button
                type="button"
                id="profile-dropdown-btn"
                class="flex items-center gap-2.5 p-1 sm:p-1.5 rounded-xl border hover:border-slate-600 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                style="background: var(--color-bg-surface); border-color: var(--color-border-subtle);"
                aria-haspopup="true"
                aria-expanded="false"
            >
                <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold text-white flex-shrink-0"
                    style="background: var(--gradient-primary);">
                    {{ $initials }}
                </div>
                <div class="hidden md:flex flex-col text-left pr-1">
                    <span class="text-xs font-semibold text-white leading-tight">
                        {{ $adminUser->name ?? 'Administrator' }}
                    </span>
                    <span class="text-[10px] text-slate-400 leading-tight">
                        Admin
                    </span>
                </div>
                <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" id="profile-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>

            {{-- Dropdown Menu --}}
            <div
                id="profile-dropdown-menu"
                class="hidden absolute right-0 mt-2 w-56 rounded-2xl border shadow-2xl py-2 z-50 backdrop-blur-xl animate-in fade-in zoom-in-95 duration-150"
                style="background: #0F172A; border-color: var(--color-border-default);"
                role="menu"
                aria-orientation="vertical"
                aria-labelledby="profile-dropdown-btn"
            >
                {{-- User Info Header --}}
                <div class="px-4 py-2.5 border-b border-white/5">
                    <p class="text-xs font-bold text-white truncate">
                        {{ $adminUser->name ?? 'Administrator' }}
                    </p>
                    <p class="text-[11px] text-slate-400 truncate">
                        {{ $adminUser->email ?? 'admin@portfolio' }}
                    </p>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-medium tracking-wide border border-blue-500/30 bg-blue-500/10 text-blue-400">
                            Super Admin
                        </span>
                    </div>
                </div>

                {{-- Menu Items --}}
                <div class="py-1">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-white/5 transition-colors"
                        role="menuitem"
                    >
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                        </svg>
                        <span>Dashboard Overview</span>
                    </a>

                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-white/5 transition-colors"
                        role="menuitem"
                    >
                        <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                        </svg>
                        <span>View Live Portfolio ↗</span>
                    </a>
                </div>

                {{-- Sign Out Button --}}
                <div class="pt-1 border-t border-white/5">
                    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                        @csrf
                        <button
                            type="submit"
                            class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition-colors cursor-pointer"
                            role="menuitem"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                            </svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
