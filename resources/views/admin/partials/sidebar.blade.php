{{--
    Admin Dashboard Sidebar Navigation
    - Left-hand navigation panel
    - Reusable across all admin modules
    - Supports desktop sticky view and mobile drawer
--}}

@php
    $currentRoute = request()->route()?->getName();
    $adminUser = Auth::user();
    $initials = $adminUser ? strtoupper(substr($adminUser->name, 0, 2)) : 'AD';
    $unreadMessagesCount = \Illuminate\Support\Facades\Schema::hasTable('contact_messages')
        ? \App\Models\ContactMessage::unread()->count()
        : 0;

    $menuItems = [
        [
            'title' => 'Overview',
            'route' => 'admin.dashboard',
            'icon' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
            'active' => $currentRoute === 'admin.dashboard',
            'enabled' => true,
        ],
        [
            'title' => 'Projects',
            'route' => 'admin.projects.index',
            'icon' => 'M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776',
            'active' => str_starts_with($currentRoute ?? '', 'admin.projects'),
            'enabled' => true,
        ],
        [
            'title' => 'Certificates',
            'route' => 'admin.certificates.index',
            'icon' => 'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9',
            'active' => str_starts_with($currentRoute ?? '', 'admin.certificates'),
            'enabled' => true,
        ],
        [
            'title' => 'Messages',
            'route' => 'admin.messages.index',
            'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75',
            'active' => str_starts_with($currentRoute ?? '', 'admin.messages'),
            'enabled' => true,
            'count_badge' => $unreadMessagesCount > 0 ? $unreadMessagesCount : null,
        ],
        [
            'title' => 'Skills',
            'route' => null,
            'icon' => 'M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5',
            'active' => false,
            'enabled' => false,
            'badge' => 'Phase 3',
        ],
        [
            'title' => 'Experience',
            'route' => null,
            'icon' => 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z',
            'active' => false,
            'enabled' => false,
            'badge' => 'Phase 3',
        ],
        [
            'title' => 'Education',
            'route' => null,
            'icon' => 'M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5',
            'active' => false,
            'enabled' => false,
            'badge' => 'Phase 3',
        ],
        [
            'title' => 'Settings',
            'route' => null,
            'icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
            'active' => false,
            'enabled' => false,
            'badge' => 'Phase 3',
        ],
    ];
@endphp

<aside
    id="admin-sidebar"
    class="fixed lg:sticky top-0 bottom-0 left-0 z-50 w-64 flex flex-col justify-between border-r transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 h-screen select-none overflow-hidden"
    style="background: #0B1222; border-color: var(--color-border-subtle);"
    aria-label="Admin sidebar navigation"
>
    {{-- Top Section: Logo & Nav List --}}
    <div class="flex-1 flex flex-col min-h-0">

        {{-- Sidebar Brand Header --}}
        <div class="h-16 px-5 border-b flex items-center justify-between flex-shrink-0" style="border-color: var(--color-border-subtle);">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 no-underline group">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg text-xs font-extrabold text-white shadow-md transition-transform group-hover:scale-105"
                    style="background: var(--gradient-primary);">
                    MD
                </span>
                <div class="flex flex-col">
                    <span class="font-extrabold text-sm tracking-tight" style="color: var(--color-text-primary);">
                        MAHA<span style="color: var(--color-accent-blue);">.</span>DEV
                    </span>
                    <span class="text-[9px] font-mono tracking-wider uppercase font-semibold" style="color: var(--color-accent-blue-light);">
                        ADMIN PANEL
                    </span>
                </div>
            </a>

            {{-- Close button for mobile drawer --}}
            <button
                type="button"
                id="admin-sidebar-close"
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-colors"
                aria-label="Close navigation drawer"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Scrollable Navigation Menu --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5" aria-label="Main menu">
            <div class="px-3 pb-2 text-[10px] font-bold tracking-widest uppercase font-mono" style="color: var(--color-text-muted);">
                Management
            </div>

            @foreach ($menuItems as $item)
                @if ($item['enabled'])
                    {{-- Active Link --}}
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all duration-200 group relative {{ $item['active'] ? 'text-white' : 'hover:text-white' }}"
                        style="color: {{ $item['active'] ? '#FFFFFF' : 'var(--color-text-secondary)' }}; background: {{ $item['active'] ? 'rgba(37,99,235,0.14)' : 'transparent' }}; border: 1px solid {{ $item['active'] ? 'rgba(37,99,235,0.3)' : 'transparent' }};"
                        @if(!$item['active'])
                            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.03)';"
                            onmouseout="this.style.backgroundColor='transparent';"
                        @endif
                    >
                        {{-- Active left indicator bar --}}
                        @if($item['active'])
                            <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full" style="background: var(--gradient-primary);"></span>
                        @endif

                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ $item['active'] ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span>{{ $item['title'] }}</span>
                        </div>

                        @if(!empty($item['count_badge']))
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                {{ $item['count_badge'] }}
                            </span>
                        @elseif($item['active'])
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 shadow-sm"></span>
                        @endif
                    </a>
                @else
                    {{-- Disabled / Phase 3 Link --}}
                    <div
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium cursor-not-allowed select-none opacity-50 group"
                        style="color: var(--color-text-muted);"
                        title="{{ $item['title'] }} module is scheduled for Phase 3"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span>{{ $item['title'] }}</span>
                        </div>

                        @if(isset($item['badge']))
                            <span class="text-[9px] px-1.5 py-0.5 rounded font-mono border border-white/5 bg-white/5 text-slate-400">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </div>
                @endif
            @endforeach
        </nav>
    </div>

    {{-- Bottom Section: User Info & Actions --}}
    <div class="p-3 border-t flex-shrink-0 space-y-2" style="border-color: var(--color-border-subtle); background: #080D1A;">
        {{-- View Public Portfolio Action --}}
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition-colors hover:bg-white/5 hover:text-white"
            style="color: var(--color-text-secondary);"
        >
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
                <span>View Portfolio</span>
            </div>
            <span class="text-[10px] text-slate-400 font-mono">Live ↗</span>
        </a>

        {{-- Logged In User Pill --}}
        <div class="p-2.5 rounded-xl border flex items-center justify-between gap-3"
            style="background: var(--color-bg-surface); border-color: var(--color-border-subtle);">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                    style="background: var(--gradient-primary);">
                    {{ $initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold truncate text-white">
                        {{ $adminUser->name ?? 'Administrator' }}
                    </p>
                    <p class="text-[10px] truncate" style="color: var(--color-text-muted);">
                        {{ $adminUser->email ?? 'admin@portfolio' }}
                    </p>
                </div>
            </div>

            {{-- Logout Icon Button --}}
            <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                @csrf
                <button
                    type="submit"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors cursor-pointer"
                    title="Sign Out"
                    aria-label="Sign Out"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
