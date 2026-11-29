{{--
    Footer Component
    - Brand: MAHA.DEV
    - Short description
    - Quick links to all sections
    - Social / Connect links
    - Dynamic copyright year: © {{ date('Y') }} Maha Divta Sembiring. All rights reserved.
    - Smooth back to top link
--}}

<footer
    class="relative border-t mt-20 pt-16 pb-12 overflow-hidden"
    style="background: #060A14; border-color: var(--color-border-subtle);"
    role="contentinfo"
>
    {{-- Ambient footer glow --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-3/4 h-48 rounded-full blur-3xl opacity-5"
            style="background: radial-gradient(circle, rgba(37,99,235,0.6) 0%, transparent 70%);"></div>
    </div>

    <div class="container-portfolio relative z-10">

        {{-- Top Row: 3 main columns --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12 pb-12 border-b" style="border-color: var(--color-border-subtle);">

            {{-- 1. Brand & Bio (md:col-span-6 lg:col-span-5) --}}
            <div class="md:col-span-6 lg:col-span-5 space-y-4">
                <a
                    href="#hero"
                    class="group inline-flex items-center gap-2.5 text-xl font-bold tracking-tight no-underline"
                    aria-label="Maha Divta Sembiring — Back to top"
                >
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg text-sm font-extrabold text-white"
                        style="background: var(--gradient-primary);">
                        MD
                    </span>
                    <span style="color: var(--color-text-primary);">
                        MAHA<span style="color: var(--color-accent-blue);">.</span>DEV
                    </span>
                </a>

                <p class="text-sm leading-relaxed max-w-sm" style="color: var(--color-text-secondary);">
                    Full-Stack Developer focused on Front-End Development, building modern and user-friendly digital experiences.
                </p>

                <div class="inline-flex items-center gap-2 text-xs pt-1" style="color: var(--color-text-muted);">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Open for collaboration & opportunities</span>
                </div>
            </div>

            {{-- 2. Quick Links (md:col-span-3 lg:col-span-3) --}}
            <div class="md:col-span-3 lg:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider mb-4" style="color: var(--color-text-primary);">
                    Quick Links
                </h3>
                <ul class="space-y-2.5 text-sm" style="color: var(--color-text-secondary);">
                    <li>
                        <a href="#hero" class="hover:text-white transition-colors duration-200">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="#about" class="hover:text-white transition-colors duration-200">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="#skills" class="hover:text-white transition-colors duration-200">
                            Skills
                        </a>
                    </li>
                    <li>
                        <a href="#projects" class="hover:text-white transition-colors duration-200">
                            Projects
                        </a>
                    </li>
                    <li>
                        <a href="#experience" class="hover:text-white transition-colors duration-200">
                            Experience
                        </a>
                    </li>
                    <li>
                        <a href="#contact" class="hover:text-white transition-colors duration-200">
                            Contact
                        </a>
                    </li>
                </ul>
            </div>

            {{-- 3. Social & Connect (md:col-span-3 lg:col-span-4) --}}
            <div class="md:col-span-3 lg:col-span-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider mb-4" style="color: var(--color-text-primary);">
                    Connect
                </h3>
                <ul class="space-y-3 text-sm">
                    <li>
                        <a
                            href="https://linkedin.com/in/maha-divta-sembiring/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 hover:text-white transition-colors duration-200 group"
                            style="color: var(--color-text-secondary);"
                        >
                            <svg class="w-4 h-4 text-purple-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                            <span>LinkedIn Profile</span>
                            <span class="text-xs opacity-0 group-hover:opacity-100 transition-opacity">↗</span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="https://github.com/mahadivta22"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 hover:text-white transition-colors duration-200 group"
                            style="color: var(--color-text-secondary);"
                        >
                            <svg class="w-4 h-4 text-slate-300" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            <span>GitHub (Placeholder)</span>
                            <span class="text-xs opacity-0 group-hover:opacity-100 transition-opacity">↗</span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="mailto:contact@mahadivta.dev"
                            class="inline-flex items-center gap-2 hover:text-white transition-colors duration-200 group"
                            style="color: var(--color-text-secondary);"
                        >
                            <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <span>Email (Placeholder)</span>
                            <span class="text-xs opacity-0 group-hover:opacity-100 transition-opacity">↗</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Bottom Row: Copyright & Back to Top --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 text-xs" style="color: var(--color-text-muted);">
            <p>© {{ date('Y') }} Maha Divta Sembiring. All rights reserved.</p>

            <a
                href="#hero"
                class="inline-flex items-center gap-1.5 hover:text-white transition-colors duration-200"
                aria-label="Back to top of page"
            >
                <span>Back to top</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
            </a>
        </div>

    </div>
</footer>
