<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Administrative Sign In — Maha Divta Sembiring Portfolio">
        <meta name="robots" content="noindex, nofollow">

        <title>Admin Sign In — MAHA.DEV</title>

        {{-- Google Fonts: Plus Jakarta Sans --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        {{-- Vite Assets --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="min-h-screen antialiased flex flex-col justify-between relative overflow-x-hidden selection:bg-blue-600 selection:text-white"
        style="background-color: var(--color-bg-base); color: var(--color-text-secondary);"
    >
        {{-- Ambient Background Glows --}}
        <div class="fixed inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
            {{-- Blue Glow (Top Left) --}}
            <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full blur-3xl opacity-20"
                style="background: radial-gradient(circle, rgba(37,99,235,0.6) 0%, transparent 70%);"></div>

            {{-- Purple Glow (Bottom Right) --}}
            <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full blur-3xl opacity-20"
                style="background: radial-gradient(circle, rgba(139,92,246,0.6) 0%, transparent 70%);"></div>

            {{-- Subtle Background Grid Pattern --}}
            <div class="absolute inset-0 opacity-[0.03]"
                style="background-image: linear-gradient(var(--color-border-default) 1px, transparent 1px), linear-gradient(90deg, var(--color-border-default) 1px, transparent 1px); background-size: 48px 48px;"></div>
        </div>

        {{-- Top Navigation Bar: Minimal --}}
        <header class="relative z-10 w-full px-6 py-5">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <a
                    href="{{ route('home') }}"
                    class="group inline-flex items-center gap-2 text-sm font-semibold transition-colors duration-200"
                    style="color: var(--color-text-muted);"
                    onmouseover="this.style.color='var(--color-text-primary)';"
                    onmouseout="this.style.color='var(--color-text-muted)';"
                >
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Back to Portfolio</span>
                </a>

                <div class="inline-flex items-center gap-1.5 text-xs font-mono" style="color: var(--color-text-muted);">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Admin Portal</span>
                </div>
            </div>
        </header>

        {{-- Main Centered Authentication Area --}}
        <main class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-8 my-auto">
            <div class="w-full max-w-md">

                {{-- Authentication Card --}}
                <div
                    class="rounded-2xl border p-7 sm:p-9 shadow-2xl relative overflow-hidden card-hover"
                    style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                >
                    {{-- Ambient Top Glow Line inside card --}}
                    <div class="absolute top-0 left-0 right-0 h-1"
                        style="background: var(--gradient-primary-h);"></div>

                    {{-- 1. Logo MAHA.DEV --}}
                    <div class="flex items-center justify-center gap-2.5 mb-6">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl text-sm font-extrabold text-white shadow-lg"
                            style="background: var(--gradient-primary);">
                            MD
                        </span>
                        <span class="text-xl font-bold tracking-tight" style="color: var(--color-text-primary);">
                            MAHA<span style="color: var(--color-accent-blue);">.</span>DEV
                        </span>
                    </div>

                    {{-- 2. Heading "Welcome Back" --}}
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-center mb-2" style="color: var(--color-text-primary);">
                        Welcome Back
                    </h1>

                    {{-- 3. Description --}}
                    <p class="text-xs sm:text-sm text-center leading-relaxed mb-6" style="color: var(--color-text-secondary);">
                        Sign in to access your portfolio administration.
                    </p>

                    {{-- Status Alert (e.g. after logout) --}}
                    @if (session('status'))
                        <div
                            class="mb-5 p-3.5 rounded-xl border text-xs flex items-center gap-2.5 transition-all"
                            style="background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.25); color: #34D399;"
                            role="status"
                        >
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- 9. Validation Error Messages Alert --}}
                    @if (isset($errors) && $errors->any())
                        <div
                            class="mb-5 p-4 rounded-xl border text-xs flex items-start gap-3 transition-all"
                            style="background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.25); color: #FCA5A5;"
                            role="alert"
                        >
                            <svg class="w-5 h-5 text-rose-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                            </svg>
                            <div class="space-y-1">
                                <span class="font-semibold text-white block">Authentication Failed</span>
                                @foreach ($errors->all() as $error)
                                    <p class="leading-relaxed">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Login Form --}}
                    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4" novalidate>
                        @csrf

                        {{-- 4. Email Input --}}
                        <div>
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--color-text-secondary);">
                                Email Address
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none" style="color: var(--color-text-muted);">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                    </svg>
                                </span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="admin@example.com"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border text-sm transition-all duration-200 outline-none focus:ring-1 focus:ring-blue-500/50"
                                    style="background: var(--color-bg-elevated); border-color: {{ (isset($errors) && $errors->has('email')) ? 'rgba(239, 68, 68, 0.4)' : 'var(--color-border-default)' }}; color: var(--color-text-primary);"
                                >
                            </div>
                        </div>

                        {{-- 5. Password Input + 6. Show/Hide Password --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-secondary);">
                                    Password
                                </label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none" style="color: var(--color-text-muted);">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="w-full pl-10 pr-11 py-3 rounded-xl border text-sm transition-all duration-200 outline-none focus:ring-1 focus:ring-blue-500/50"
                                    style="background: var(--color-bg-elevated); border-color: {{ (isset($errors) && $errors->has('password')) ? 'rgba(239, 68, 68, 0.4)' : 'var(--color-border-default)' }}; color: var(--color-text-primary);"
                                >
                                {{-- Show/Hide Password Toggle Button --}}
                                <button
                                    type="button"
                                    id="toggle-password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 transition-colors focus:outline-none"
                                    style="color: var(--color-text-muted);"
                                    aria-label="Show or hide password"
                                    aria-pressed="false"
                                >
                                    {{-- Eye Open Icon (Visible state) --}}
                                    <svg id="eye-open-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{-- Eye Closed / Slash Icon (Hidden state) --}}
                                    <svg id="eye-closed-icon" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- 7. Remember Me Checkbox --}}
                        <div class="flex items-center justify-between pt-1">
                            <label for="remember" class="flex items-center gap-2.5 cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    id="remember"
                                    name="remember"
                                    value="1"
                                    {{ old('remember') ? 'checked' : '' }}
                                    class="w-4 h-4 rounded border transition-colors cursor-pointer accent-blue-600 focus:ring-1 focus:ring-blue-500/50"
                                    style="background-color: var(--color-bg-elevated); border-color: var(--color-border-default);"
                                >
                                <span class="text-xs font-medium" style="color: var(--color-text-secondary);">
                                    Remember me on this device
                                </span>
                            </label>
                        </div>

                        {{-- 8. Sign In Button --}}
                        <div class="pt-3">
                            <button
                                type="submit"
                                class="btn btn-primary w-full py-3 text-sm font-semibold inline-flex items-center justify-center gap-2 cursor-pointer shadow-lg transition-transform active:scale-[0.99]"
                            >
                                <span>Sign In to Dashboard</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </button>
                        </div>
                    </form>

                    {{-- Security Notice Footer --}}
                    <div class="mt-6 pt-5 border-t text-center text-[11px]" style="border-color: var(--color-border-subtle); color: var(--color-text-muted);">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                            Protected administrative area · Encrypted sessions
                        </span>
                    </div>

                </div>

                {{-- 10. Back to Portfolio Link (Below Card) --}}
                <div class="text-center mt-6">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold hover:text-white transition-colors"
                        style="color: var(--color-text-muted);"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Return to Public Portfolio</span>
                    </a>
                </div>

            </div>
        </main>

        {{-- Minimal Footer --}}
        <footer class="relative z-10 w-full px-6 py-4 text-center text-xs" style="color: var(--color-text-muted);">
            <p>© {{ date('Y') }} Maha Divta Sembiring. All rights reserved.</p>
        </footer>

        {{-- Show / Hide Password Script --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggleBtn = document.getElementById('toggle-password');
                const passwordInput = document.getElementById('password');
                const eyeOpen = document.getElementById('eye-open-icon');
                const eyeClosed = document.getElementById('eye-closed-icon');

                if (toggleBtn && passwordInput) {
                    toggleBtn.addEventListener('click', function () {
                        const isPassword = passwordInput.getAttribute('type') === 'password';
                        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                        toggleBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                        if (eyeOpen && eyeClosed) {
                            eyeOpen.classList.toggle('hidden', isPassword);
                            eyeClosed.classList.toggle('hidden', !isPassword);
                        }
                    });
                }
            });
        </script>
    </body>
</html>
