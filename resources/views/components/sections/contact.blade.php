{{--
    Contact Section
    - Section ID: contact
    - Two-column responsive layout: Contact info & channels (left) | Contact form (right)
    - Honest frontend-only design with clear Phase 2 backend notices
    - Accessible form fields with labels and floating focus rings
--}}

<section
    id="contact"
    class="relative py-16 lg:py-24 overflow-hidden"
    aria-label="Contact section"
>
    {{-- Background subtle ambient glow --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 -right-48 w-96 h-96 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(37,99,235,0.45) 0%, transparent 70%);"></div>
        <div class="absolute bottom-1/4 -left-48 w-96 h-96 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);"></div>
    </div>

    <div class="container-portfolio relative z-10">

        {{-- Section Heading --}}
        <x-ui.section-heading
            eyebrow="GET IN TOUCH"
            title="Let's Work Together"
            subtitle="Have a project in mind or want to discuss an opportunity? Feel free to reach out. I'm always open to connecting and exploring new opportunities."
        />

        {{-- Contact Content Layout: 2 Columns on Desktop --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 mt-12 lg:mt-16 items-start">

            {{-- ══════════════════════════════════════════════
                 LEFT COLUMN: Contact Info & Channels (5 cols)
            ══════════════════════════════════════════════ --}}
            <div class="lg:col-span-5 space-y-6 reveal">

                {{-- Availability Status Badge --}}
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full text-xs font-semibold border"
                    style="background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.25); color: #34D399;">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Available for New Opportunities</span>
                </div>

                {{-- Introductory Text --}}
                <p class="text-sm sm:text-base leading-relaxed" style="color: var(--color-text-secondary);">
                    I'm actively interested in full-stack and front-end development roles, collaborative projects, and engineering challenges. Choose your preferred channel below to start a conversation:
                </p>

                {{-- Contact Method Cards --}}
                <div class="space-y-4 pt-2">

                    {{-- 1. Email Card --}}
                    <div class="rounded-xl border p-4 sm:p-5 card-hover flex items-start gap-4"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                            style="background: rgba(37,99,235,0.12); border: 1px solid rgba(37,99,235,0.25);">
                            <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-muted);">Email</span>
                                <span class="badge badge-neutral text-[10px]">Placeholder</span>
                            </div>
                            <p class="text-sm font-semibold truncate mb-2" style="color: var(--color-text-primary);">
                                contact@mahadivta.dev
                            </p>
                            <a
                                href="mailto:contact@mahadivta.dev"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold hover:underline"
                                style="color: var(--color-accent-blue-light);"
                            >
                                <span>Send an Email</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    {{-- 2. LinkedIn Card --}}
                    <div class="rounded-xl border p-4 sm:p-5 card-hover flex items-start gap-4"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                            style="background: rgba(139,92,246,0.12); border: 1px solid rgba(139,92,246,0.25);">
                            <svg class="w-5 h-5 text-purple-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-xs font-semibold uppercase tracking-wider block mb-1" style="color: var(--color-text-muted);">LinkedIn</span>
                            <p class="text-sm font-semibold truncate mb-2" style="color: var(--color-text-primary);">
                                maha-divta-sembiring
                            </p>
                            <a
                                href="https://linkedin.com/in/maha-divta-sembiring/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold hover:underline"
                                style="color: var(--color-accent-purple-light);"
                            >
                                <span>Connect on LinkedIn</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    {{-- 3. GitHub Card --}}
                    <div class="rounded-xl border p-4 sm:p-5 card-hover flex items-start gap-4"
                        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                            style="background: rgba(255,255,255,0.06); border: 1px solid var(--color-border-subtle);">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="color: var(--color-text-secondary);">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-muted);">GitHub</span>
                                <span class="badge badge-neutral text-[10px]">Placeholder</span>
                            </div>
                            <p class="text-sm font-semibold truncate mb-2" style="color: var(--color-text-primary);">
                                github.com/mahadivta
                            </p>
                            <a
                                href="https://github.com/mahadivta22"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold hover:underline"
                                style="color: var(--color-text-primary);"
                            >
                                <span>View GitHub Profile</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 RIGHT COLUMN: Visual Contact Form (7 cols)
            ══════════════════════════════════════════════ --}}
            <div class="lg:col-span-7 reveal">

                <div
                    class="rounded-2xl border p-6 sm:p-8 card-hover relative overflow-hidden"
                    style="background: var(--color-bg-surface); border-color: var(--color-border-default);"
                >
                    {{-- Form Header --}}
                    <div class="mb-6">
                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-2" style="color: var(--color-text-primary);">
                            Send a Message
                        </h3>
                        <p class="text-xs sm:text-sm" style="color: var(--color-text-muted);">
                            Fill out the form below to send a direct inquiry, or connect via the channels on the left.
                        </p>
                    </div>

                    {{-- Server Flash Success Notice --}}
                    @if(session('contact_success'))
                        <div class="mb-6 p-4 rounded-xl border text-xs flex items-start gap-3"
                            style="background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.3); color: #34D399;">
                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('contact_success') }}</span>
                        </div>
                    @endif

                    {{-- Server Validation Errors --}}
                    @if($errors->hasAny(['name', 'email', 'subject', 'message']))
                        <div class="mb-6 p-4 rounded-xl border text-xs"
                            style="background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.3); color: #F87171;">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach(['name', 'email', 'subject', 'message'] as $field)
                                    @error($field)
                                        <li>{{ $message }}</li>
                                    @enderror
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Contact Form --}}
                    <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                        @csrf
                        {{-- Row: Name & Email --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--color-text-secondary);">
                                    Your Name <span class="text-blue-400">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="e.g. John Doe"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm transition-all duration-200 outline-none focus:ring-1 focus:ring-blue-500/50"
                                    style="background: var(--color-bg-elevated); border-color: var(--color-border-default); color: var(--color-text-primary);"
                                >
                            </div>

                            <div>
                                <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--color-text-secondary);">
                                    Email Address <span class="text-blue-400">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="e.g. john@example.com"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm transition-all duration-200 outline-none focus:ring-1 focus:ring-blue-500/50"
                                    style="background: var(--color-bg-elevated); border-color: var(--color-border-default); color: var(--color-text-primary);"
                                >
                            </div>
                        </div>

                        {{-- Subject --}}
                        <div>
                            <label for="contact-subject" class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--color-text-secondary);">
                                Subject <span class="text-blue-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact-subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                required
                                placeholder="e.g. Project Inquiry / Collaboration Opportunity"
                                class="w-full px-4 py-2.5 rounded-xl border text-sm transition-all duration-200 outline-none focus:ring-1 focus:ring-blue-500/50"
                                style="background: var(--color-bg-elevated); border-color: var(--color-border-default); color: var(--color-text-primary);"
                            >
                        </div>

                        {{-- Message --}}
                        <div>
                            <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--color-text-secondary);">
                                Message <span class="text-blue-400">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="4"
                                required
                                placeholder="Hello Maha, I would like to discuss..."
                                class="w-full px-4 py-2.5 rounded-xl border text-sm transition-all duration-200 outline-none focus:ring-1 focus:ring-blue-500/50 resize-y"
                                style="background: var(--color-bg-elevated); border-color: var(--color-border-default); color: var(--color-text-primary);"
                            >{{ old('message') }}</textarea>
                        </div>

                        {{-- Submit Button --}}
                        <div class="pt-2">
                            <button
                                type="submit"
                                id="contact-submit-btn"
                                class="btn btn-primary w-full py-3 text-sm inline-flex items-center justify-center gap-2"
                            >
                                <span>Send Message</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                                </svg>
                            </button>
                        </div>
                    </form>

                    {{-- Honest Feedback Notification Box --}}
                    <div
                        id="contact-form-notice"
                        class="hidden mt-4 p-4 rounded-xl border text-xs"
                        role="status"
                    ></div>
                </div>

            </div>

        </div>

    </div>
</section>
