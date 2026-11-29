{{--
    About Me Section
    - Two-column layout: left (text) | right (education & highlights)
    - Scroll reveal animation
    - Responsive: stacked mobile, 2-col lg+
--}}

<section
    id="about"
    class="relative pt-12 pb-6 lg:pt-16 lg:pb-8 overflow-hidden"
    aria-label="About me section"
>
    {{-- Background subtle decoration --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/3 -right-40 w-72 h-72 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(37,99,235,0.5) 0%, transparent 70%);"></div>
    </div>

    <div class="container-portfolio relative z-10">

        {{-- Section Heading --}}
        <x-ui.section-heading
            eyebrow="ABOUT ME"
            title="Get to Know Me Better"
        />

        {{-- Content: 2-column --}}
        <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 mt-12 lg:mt-16">

            {{-- ═══════════════════════════════════
                 LEFT COLUMN — Profile Text
            ═══════════════════════════════════ --}}
            <div class="flex-1 space-y-6 reveal">

                {{-- Introduction --}}
                <p class="text-base sm:text-lg leading-relaxed" style="color: var(--color-text-secondary);">
                    I'm <span class="font-semibold" style="color: var(--color-text-primary);">Maha Divta Sembiring</span>,
                    a Full-Stack Developer with a strong interest in
                    <span class="font-semibold" style="color: var(--color-accent-blue-light);">Front-End Development</span>
                    and modern web technologies. I enjoy building responsive, user-friendly applications and transforming
                    ideas into functional digital experiences.
                </p>

                {{-- Additional paragraph --}}
                <p class="text-base sm:text-lg leading-relaxed" style="color: var(--color-text-secondary);">
                    With a background in Software Engineering Technology, I have experience developing web and mobile
                    applications, working with databases, and exploring modern technologies to create practical solutions.
                </p>

                {{-- Quick facts row --}}
                <div class="grid grid-cols-2 gap-4 pt-4">
                    {{-- Fact: Focus --}}
                    <div class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg flex-shrink-0"
                            style="background: rgba(37,99,235,0.1); border: 1px solid rgba(37,99,235,0.15);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="color: var(--color-accent-blue-light);">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold" style="color: var(--color-text-primary);">Focus</div>
                            <div class="text-xs" style="color: var(--color-text-muted);">Front-End Development</div>
                        </div>
                    </div>

                    {{-- Fact: Role --}}
                    <div class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg flex-shrink-0"
                            style="background: rgba(139,92,246,0.1); border: 1px solid rgba(139,92,246,0.15);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="color: var(--color-accent-purple-light);">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold" style="color: var(--color-text-primary);">Role</div>
                            <div class="text-xs" style="color: var(--color-text-muted);">Full-Stack Developer</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ═══════════════════════════════════
                 RIGHT COLUMN — Education & Highlights
            ═══════════════════════════════════ --}}
            <div class="flex-1 space-y-5 reveal">

                {{-- Education Card --}}
                <div class="rounded-xl border p-5 lg:p-6 card-hover"
                    style="background: var(--color-bg-surface); border-color: var(--color-border-default);">

                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg"
                            style="background: var(--gradient-subtle);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="color: var(--color-accent-blue-light);">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold" style="color: var(--color-text-primary);">Education</h3>
                            <p class="text-xs" style="color: var(--color-text-muted);">Academic Background</p>
                        </div>
                    </div>

                    <div class="space-y-2 pl-1">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold" style="color: var(--color-text-primary);">Diploma IV (D4)</span>
                            <span class="badge badge-blue">GPA 3.76</span>
                        </div>
                        <p class="text-sm font-medium" style="color: var(--color-accent-blue-light);">
                            Software Engineering Technology
                        </p>
                        <p class="text-sm" style="color: var(--color-text-muted);">
                            Politeknik Negeri Medan
                        </p>
                    </div>
                </div>

                {{-- Experience Card --}}
                <div class="rounded-xl border p-5 lg:p-6 card-hover"
                    style="background: var(--color-bg-surface); border-color: var(--color-border-default);">

                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg"
                            style="background: rgba(139,92,246,0.1); border: 1px solid rgba(139,92,246,0.1);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="color: var(--color-accent-purple-light);">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold" style="color: var(--color-text-primary);">Experience</h3>
                            <p class="text-xs" style="color: var(--color-text-muted);">Professional & Projects</p>
                        </div>
                    </div>

                    <div class="space-y-4 pl-1">
                        {{-- IT Support Intern --}}
                        <div>
                            <p class="text-sm font-semibold" style="color: var(--color-text-primary);">IT Support Intern</p>
                            <p class="text-xs" style="color: var(--color-accent-purple-light);">PT Prima Multi Terminal</p>
                        </div>

                        {{-- Divider --}}
                        <div class="w-full h-px" style="background: var(--color-border-subtle);"></div>

                        {{-- Project Highlights --}}
                        <div>
                            <p class="text-xs font-semibold tracking-widest uppercase mb-2.5"
                                style="color: var(--color-text-muted);">Project Highlights</p>
                            <div class="space-y-2.5">
                                <div class="flex items-start gap-2.5">
                                    <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full mt-1.5" style="background: var(--gradient-primary);"></span>
                                    <div>
                                        <p class="text-sm font-medium" style="color: var(--color-text-primary);">CattleAI</p>
                                        <p class="text-xs" style="color: var(--color-text-muted);">Cattle Disease Detection Application</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full mt-1.5" style="background: var(--gradient-primary);"></span>
                                    <div>
                                        <p class="text-sm font-medium" style="color: var(--color-text-primary);">Senaraya</p>
                                        <p class="text-xs" style="color: var(--color-text-muted);">Laravel-based Guitar Store Website</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- end right column --}}

        </div>
    </div>
</section>
