<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>@yield('title', 'Admin Dashboard') — MAHA.DEV</title>

        {{-- Google Fonts: Plus Jakarta Sans --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        {{-- Vite Assets --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
    </head>
    <body
        class="min-h-screen antialiased flex text-slate-300 selection:bg-blue-600 selection:text-white"
        style="background-color: var(--color-bg-base);"
    >
        {{-- Mobile Sidebar Drawer Overlay --}}
        <div
            id="admin-sidebar-overlay"
            class="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-300 opacity-0"
            aria-hidden="true"
        ></div>

        {{-- Admin Sidebar Navigation --}}
        @include('admin.partials.sidebar')

        {{-- Main Content Container (Right Column) --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">

            {{-- Topbar Header --}}
            @include('admin.partials.topbar')

            {{-- Main Dynamic Content Area --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{-- Flash Messages --}}
                @if (session('status') || session('success'))
                    <div id="admin-flash-message" class="mb-6 p-4 rounded-xl border flex items-center justify-between text-xs sm:text-sm font-medium"
                        style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.25); color: #34D399;">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('status') ?? session('success') }}</span>
                        </div>
                        <button type="button" onclick="document.getElementById('admin-flash-message')?.remove()" class="text-emerald-400 hover:text-emerald-300">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Admin Footer --}}
            <footer class="mt-auto border-t py-4 px-6 text-center text-xs text-slate-500" style="border-color: var(--color-border-subtle); background: #0B1222;">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p>
                        &copy; {{ date('Y') }} Maha Divta Sembiring. All rights reserved.
                    </p>
                    <p class="font-mono text-[11px] text-slate-500">
                        Portfolio Admin Panel &middot; <span class="text-blue-400">Phase 2: Foundation</span>
                    </p>
                </div>
            </footer>
        </div>

        {{-- Admin Interactive Scripts: Sidebar Drawer & Profile Dropdown --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // --- Mobile Sidebar Drawer ---
                const menuToggle = document.getElementById('admin-menu-toggle');
                const sidebarClose = document.getElementById('admin-sidebar-close');
                const sidebar = document.getElementById('admin-sidebar');
                const overlay = document.getElementById('admin-sidebar-overlay');

                function openSidebar() {
                    if (!sidebar || !overlay) return;
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                    // Force reflow for smooth opacity transition
                    void overlay.offsetWidth;
                    overlay.classList.remove('opacity-0');
                    overlay.classList.add('opacity-100');
                    menuToggle?.setAttribute('aria-expanded', 'true');
                    document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
                }

                function closeSidebar() {
                    if (!sidebar || !overlay) return;
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.remove('opacity-100');
                    overlay.classList.add('opacity-0');
                    setTimeout(() => {
                        overlay.classList.add('hidden');
                    }, 300);
                    menuToggle?.setAttribute('aria-expanded', 'false');
                    document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
                }

                menuToggle?.addEventListener('click', openSidebar);
                sidebarClose?.addEventListener('click', closeSidebar);
                overlay?.addEventListener('click', closeSidebar);

                // --- Admin Profile Dropdown ---
                const profileBtn = document.getElementById('profile-dropdown-btn');
                const profileMenu = document.getElementById('profile-dropdown-menu');
                const profileChevron = document.getElementById('profile-chevron');
                const profileContainer = document.getElementById('profile-dropdown-container');

                function toggleProfileDropdown() {
                    if (!profileMenu) return;
                    const isHidden = profileMenu.classList.contains('hidden');
                    if (isHidden) {
                        profileMenu.classList.remove('hidden');
                        profileChevron?.classList.add('rotate-180');
                        profileBtn?.setAttribute('aria-expanded', 'true');
                    } else {
                        profileMenu.classList.add('hidden');
                        profileChevron?.classList.remove('rotate-180');
                        profileBtn?.setAttribute('aria-expanded', 'false');
                    }
                }

                function closeProfileDropdown() {
                    if (!profileMenu || profileMenu.classList.contains('hidden')) return;
                    profileMenu.classList.add('hidden');
                    profileChevron?.classList.remove('rotate-180');
                    profileBtn?.setAttribute('aria-expanded', 'false');
                }

                profileBtn?.addEventListener('click', function (e) {
                    e.stopPropagation();
                    toggleProfileDropdown();
                });

                // Close dropdown on click outside
                document.addEventListener('click', function (e) {
                    if (profileContainer && !profileContainer.contains(e.target)) {
                        closeProfileDropdown();
                    }
                });

                // Close drawer and dropdown on Escape key
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        closeSidebar();
                        closeProfileDropdown();
                    }
                });
            });
        </script>

        @stack('scripts')
    </body>
</html>
