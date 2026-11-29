{{--
    Experience & Education Section
    - Vertical timeline showcasing:
      1. Professional Experience: IT Support Intern at PT Prima Multi Terminal
      2. Education: Diploma IV (D4) Software Engineering Technology at Politeknik Negeri Medan (GPA 3.76 / 4.00)
      3. Organizational Experience: Staff Divisi Agama Islam / PHBI at Himpunan Mahasiswa TRPL (Oct 2023 – Jun 2024)
    - Visual separation with category themes, timeline connector line, and icon nodes
    - Fully responsive across mobile, tablet, and desktop
--}}

<section
    id="experience"
    class="relative pt-12 pb-6 lg:pt-16 lg:pb-8 overflow-hidden"
    aria-label="Experience and education section"
>
    {{-- Background subtle ambient glow --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/3 -right-48 w-96 h-96 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);"></div>
        <div class="absolute bottom-1/3 -left-48 w-96 h-96 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(37,99,235,0.45) 0%, transparent 70%);"></div>
    </div>

    <div class="container-portfolio relative z-10">

        {{-- Section Heading --}}
        <x-ui.section-heading
            eyebrow="MY JOURNEY"
            title="Experience & Education"
            subtitle="My academic background, professional experience, and organizational involvement."
        />

        {{-- Timeline Container --}}
        <div class="relative max-w-4xl mx-auto mt-12 lg:mt-16">

            {{-- Continuous Timeline Connector Line --}}
            <div
                class="absolute left-5 sm:left-6 top-8 bottom-8 w-0.5 rounded-full pointer-events-none"
                style="background: linear-gradient(180deg, #2563EB 0%, #8B5CF6 50%, #06B6D4 100%); opacity: 0.3;"
                aria-hidden="true"
            ></div>

            <div class="space-y-8 sm:space-y-10">

                {{-- ══════════════════════════════════════════════
                     ITEM 1: Education
                     - Purple Accent Theme
                ══════════════════════════════════════════════ --}}
                <div class="relative flex items-start gap-4 sm:gap-6 reveal group">

                    {{-- Timeline Node Icon --}}
                    <div
                        class="flex-shrink-0 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center border shadow-lg transition-transform duration-300 group-hover:scale-110"
                        style="background: #0D1024; border-color: rgba(139,92,246,0.35); box-shadow: 0 0 20px rgba(139,92,246,0.2);"
                        aria-hidden="true"
                    >
                        {{-- Academic Graduation Cap SVG --}}
                        <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>
                        </svg>
                    </div>

                    {{-- Timeline Card Content --}}
                    <div
                        class="flex-1 rounded-2xl border p-5 sm:p-7 card-hover relative overflow-hidden"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                    >
                        {{-- Subtle background corner glow --}}
                        <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full blur-2xl opacity-10 pointer-events-none"
                            style="background: #8B5CF6;"></div>

                        {{-- Card Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3">
                            <span class="badge badge-purple">Formal Education</span>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border"
                                style="background: rgba(139,92,246,0.15); border-color: rgba(139,92,246,0.35); color: #C4B5FD;">
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span>GPA: 3.76 / 4.00</span>
                            </div>
                        </div>

                        {{-- Degree Title --}}
                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-1" style="color: var(--color-text-primary);">
                            Diploma IV (D4) — Software Engineering Technology
                        </h3>

                        {{-- Institution --}}
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm font-semibold" style="color: var(--color-accent-purple-light);">
                                Politeknik Negeri Medan
                            </span>
                            <span class="text-xs" style="color: var(--color-text-muted);">•</span>
                            <span class="text-xs font-medium" style="color: var(--color-text-muted);">
                                Higher Education
                            </span>
                        </div>

                        {{-- Description --}}
                        <p class="text-sm sm:text-base leading-relaxed mb-5" style="color: var(--color-text-secondary);">
                            Studied software engineering, application development, programming, database management, and software development practices.
                        </p>

                        {{-- Highlight Box & Tags --}}
                        <div class="pt-4 border-t" style="border-color: var(--color-border-subtle);">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['Software Engineering', 'Web Development', 'Mobile Application Development', 'Database Systems', 'Object-Oriented Programming'] as $tag)
                                    <span class="badge badge-neutral text-xs">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════
                     ITEM 2: Education
                     - Purple Accent Theme
                ══════════════════════════════════════════════ --}}
                <div class="relative flex items-start gap-4 sm:gap-6 reveal group">

                    {{-- Timeline Node Icon --}}
                    <div
                        class="flex-shrink-0 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center border shadow-lg transition-transform duration-300 group-hover:scale-110"
                        style="background: #0D1024; border-color: rgba(139,92,246,0.35); box-shadow: 0 0 20px rgba(139,92,246,0.2);"
                        aria-hidden="true"
                    >
                        {{-- Academic Graduation Cap SVG --}}
                        <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>
                        </svg>
                    </div>

                    {{-- Timeline Card Content --}}
                    <div
                        class="flex-1 rounded-2xl border p-5 sm:p-7 card-hover relative overflow-hidden"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                    >
                        {{-- Subtle background corner glow --}}
                        <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full blur-2xl opacity-10 pointer-events-none"
                            style="background: #8B5CF6;"></div>

                        {{-- Card Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3">
                            <span class="badge badge-purple">Independent Study</span>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border"
                                style="background: rgba(139,92,246,0.15); border-color: rgba(139,92,246,0.35); color: #C4B5FD;">
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span>Jan 2024 - Jun 2024</span>
                            </div>
                        </div>

                        {{-- Degree Title --}}
                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-1" style="color: var(--color-text-primary);">
                            Full Stack Developer – Industry Class
                        </h3>

                        {{-- Institution --}}
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm font-semibold" style="color: var(--color-accent-purple-light);">
                                Game Lab
                            </span>
                            <span class="text-xs" style="color: var(--color-text-muted);">•</span>
                            <span class="text-xs font-medium" style="color: var(--color-text-muted);">
                                Independent Study Program
                            </span>
                        </div>

                        {{-- Description --}}
                        <p class="text-sm sm:text-base leading-relaxed mb-5" style="color: var(--color-text-secondary);">
                            Participated in an industry-based independent study program focused on Full Stack Web Development, gaining practical knowledge and experience in developing web applications through structured learning and project-based activities.
                        </p>

                        {{-- Highlight Box & Tags --}}
                        <div class="pt-4 border-t" style="border-color: var(--color-border-subtle);">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['Full Stack Development', 'Frontend Development', 'Backend Development', 'Web Application', 'Project-Based Learning'] as $tag)
                                    <span class="badge badge-neutral text-xs">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════
                     ITEM 3: Professional Experience
                     - Blue Accent Theme
                ══════════════════════════════════════════════ --}}
                <div class="relative flex items-start gap-4 sm:gap-6 reveal group">

                    {{-- Timeline Node Icon --}}
                    <div
                        class="flex-shrink-0 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center border shadow-lg transition-transform duration-300 group-hover:scale-110"
                        style="background: #0B1222; border-color: rgba(37,99,235,0.35); box-shadow: 0 0 20px rgba(37,99,235,0.2);"
                        aria-hidden="true"
                    >
                        {{-- Work Briefcase SVG --}}
                        <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                        </svg>
                    </div>

                    {{-- Timeline Card Content --}}
                    <div
                        class="flex-1 rounded-2xl border p-5 sm:p-7 card-hover relative overflow-hidden"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                    >
                        {{-- Subtle background corner glow --}}
                        <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full blur-2xl opacity-10 pointer-events-none"
                            style="background: #2563EB;"></div>

                        {{-- Card Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3">
                            <span class="badge badge-blue">Professional Experience</span>
                            <span class="badge badge-neutral text-xs">Internship</span>
                        </div>

                        {{-- Job Title --}}
                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-1" style="color: var(--color-text-primary);">
                            IT Support Intern
                        </h3>

                        {{-- Company Name --}}
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm font-semibold" style="color: var(--color-accent-blue-light);">
                                PT Prima Multi Terminal
                            </span>
                            <span class="text-xs" style="color: var(--color-text-muted);">•</span>
                            <span class="text-xs font-medium" style="color: var(--color-text-muted);">
                                Technology & Operations
                            </span>
                        </div>

                        {{-- Description --}}
                        <p class="text-sm sm:text-base leading-relaxed mb-5" style="color: var(--color-text-secondary);">
                            Gained practical experience in an IT support environment, supporting technology-related activities and learning about information technology operations in a professional workplace.
                        </p>

                        {{-- Highlight Box & Tags --}}
                        <div class="pt-4 border-t" style="border-color: var(--color-border-subtle);">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['IT Support Operations', 'Hardware & Network Assistance', 'Workplace Technology', 'Technical Troubleshooting'] as $tag)
                                    <span class="badge badge-neutral text-xs">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════
                     ITEM 4: Organizational Experience
                     - Cyan Accent Theme
                ══════════════════════════════════════════════ --}}
                <div class="relative flex items-start gap-4 sm:gap-6 reveal group">

                    {{-- Timeline Node Icon --}}
                    <div
                        class="flex-shrink-0 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center border shadow-lg transition-transform duration-300 group-hover:scale-110"
                        style="background: #081320; border-color: rgba(6,182,212,0.35); box-shadow: 0 0 20px rgba(6,182,212,0.2);"
                        aria-hidden="true"
                    >
                        {{-- Users / Community Group SVG --}}
                        <svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.999-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                        </svg>
                    </div>

                    {{-- Timeline Card Content --}}
                    <div
                        class="flex-1 rounded-2xl border p-5 sm:p-7 card-hover relative overflow-hidden"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                    >
                        {{-- Subtle background corner glow --}}
                        <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full blur-2xl opacity-10 pointer-events-none"
                            style="background: #06B6D4;"></div>

                        {{-- Card Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3">
                            <span class="badge badge-cyan">Organizational Experience</span>
                            <span class="badge badge-neutral text-xs">October 2023 – June 2024</span>
                        </div>

                        {{-- Position --}}
                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-1" style="color: var(--color-text-primary);">
                            Staff Divisi Agama Islam / PHBI
                        </h3>

                        {{-- Organization Name --}}
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm font-semibold" style="color: #22D3EE;">
                                Himpunan Mahasiswa Teknologi Rekayasa Perangkat Lunak
                            </span>
                            <span class="text-xs" style="color: var(--color-text-muted);">•</span>
                            <span class="text-xs font-medium" style="color: var(--color-text-muted);">
                                Student Association
                            </span>
                        </div>

                        {{-- Description --}}
                        <p class="text-sm sm:text-base leading-relaxed mb-5" style="color: var(--color-text-secondary);">
                            Participated in organizational activities and supported Islamic religious programs and PHBI events within the student association.
                        </p>

                        {{-- Highlight Box & Tags --}}
                        <div class="pt-4 border-t" style="border-color: var(--color-border-subtle);">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['Event Coordination', 'Islamic Programs & PHBI', 'Team Collaboration', 'Student Organization'] as $tag)
                                    <span class="badge badge-neutral text-xs">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            {{-- ══════════════════════════════════════════════
                     ITEM 5: Organizational Experience
                     - Cyan Accent Theme
                ══════════════════════════════════════════════ --}}
                <div class="relative flex items-start gap-4 sm:gap-6 reveal group">

                    {{-- Timeline Node Icon --}}
                    <div
                        class="flex-shrink-0 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center border shadow-lg transition-transform duration-300 group-hover:scale-110"
                        style="background: #081320; border-color: rgba(6,182,212,0.35); box-shadow: 0 0 20px rgba(6,182,212,0.2);"
                        aria-hidden="true"
                    >
                        {{-- Users / Community Group SVG --}}
                        <svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.999-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                        </svg>
                    </div>

                    {{-- Timeline Card Content --}}
                    <div
                        class="flex-1 rounded-2xl border p-5 sm:p-7 card-hover relative overflow-hidden"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                    >
                        {{-- Subtle background corner glow --}}
                        <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full blur-2xl opacity-10 pointer-events-none"
                            style="background: #06B6D4;"></div>

                        {{-- Card Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3">
                            <span class="badge badge-cyan">Organizational Experience</span>
                            <span class="badge badge-neutral text-xs">Feb 2023 – Feb 2025</span>
                        </div>

                        {{-- Position --}}
                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-1" style="color: var(--color-text-primary);">
                            Sekretaris Umum / Unit Kegiatan Mahasiswa Islam - Politeknik Negeri Medan
                        </h3>

                        {{-- Organization Name --}}
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm font-semibold" style="color: #22D3EE;">
                                Unit Kegiatan Mahasiswa Islam
                            </span>
                            <span class="text-xs" style="color: var(--color-text-muted);">•</span>
                            <span class="text-xs font-medium" style="color: var(--color-text-muted);">
                                Student Association
                            </span>
                        </div>

                        {{-- Description --}}
                        <p class="text-sm sm:text-base leading-relaxed mb-5" style="color: var(--color-text-secondary);">
                            Responsible for managing organizational administration, preparing official correspondence and meeting documentation, maintaining organizational records, and coordinating administrative activities to support effective communication and smooth organizational operations.
                        </p>

                        {{-- Highlight Box & Tags --}}
                        <div class="pt-4 border-t" style="border-color: var(--color-border-subtle);">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['Administrative Management', 'Official Correspondence', 'Meeting Documentation', 'Organizational Coordination', 'Team Collaboration'] as $tag)
                                    <span class="badge badge-neutral text-xs">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
