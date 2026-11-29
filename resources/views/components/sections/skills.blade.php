{{--
    Tech Stack & Skills Section
    - 4 category cards in responsive grid
    - Technology items with SVG icons
    - Front-End category has visual emphasis
    - Scroll reveal animation
--}}

<section
    id="skills"
    class="relative pt-12 pb-6 lg:pt-16 lg:pb-8 overflow-hidden"
    aria-label="Tech stack and skills section"
>
    {{-- Background decoration --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute bottom-0 left-1/4 w-80 h-80 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(139,92,246,0.5) 0%, transparent 70%);"></div>
        <div class="absolute top-1/4 right-0 w-64 h-64 rounded-full blur-3xl opacity-10"
            style="background: radial-gradient(circle, rgba(37,99,235,0.4) 0%, transparent 70%);"></div>
    </div>

    <div class="container-portfolio relative z-10">

        {{-- Section Heading --}}
        <x-ui.section-heading
            eyebrow="MY TECHNOLOGIES"
            title="Technologies I Work With"
            subtitle="Tools and technologies I use to design, develop, and build modern digital applications."
        />

        {{-- Skills Grid — 4 categories --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6 mt-12 lg:mt-16">

            @php
                $categories = [
                    [
                        'title'    => 'Front-End Development',
                        'icon'     => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                        'accent'   => 'blue',
                        'featured' => true,
                        'items'    => [
                            ['name' => 'HTML5',       'icon' => 'html5'],
                            ['name' => 'CSS3',        'icon' => 'css3'],
                            ['name' => 'JavaScript',  'icon' => 'javascript'],
                            ['name' => 'Tailwind CSS','icon' => 'tailwind'],
                            ['name' => 'Blade',       'icon' => 'blade'],
                        ],
                    ],
                    [
                        'title'    => 'Back-End Development',
                        'icon'     => 'M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z',
                        'accent'   => 'purple',
                        'featured' => false,
                        'items'    => [
                            ['name' => 'PHP',     'icon' => 'php'],
                            ['name' => 'Laravel', 'icon' => 'laravel'],
                        ],
                    ],
                    [
                        'title'    => 'Database',
                        'icon'     => 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75',
                        'accent'   => 'cyan',
                        'featured' => false,
                        'items'    => [
                            ['name' => 'MySQL',    'icon' => 'mysql'],
                            ['name' => 'Firebase', 'icon' => 'firebase'],
                        ],
                    ],
                    [
                        'title'    => 'Tools & Design',
                        'icon'     => 'M11.42 15.17l-5.1-5.1a2.5 2.5 0 010-3.54l1.06-1.06a2.5 2.5 0 013.54 0l5.1 5.1a2.5 2.5 0 010 3.54l-1.06 1.06a2.5 2.5 0 01-3.54 0zM21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                        'accent'   => 'neutral',
                        'featured' => false,
                        'items'    => [
                            ['name' => 'Git',          'icon' => 'git'],
                            ['name' => 'GitHub',       'icon' => 'github'],
                            ['name' => 'VS Code',     'icon' => 'vscode'],
                            ['name' => 'Figma',        'icon' => 'figma'],
                        ],
                    ],
                    [
                        'title'    => 'Mobile Development',
                        'icon'     => 'M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm0 0v19.5m-9.75-9.75h19.5',
                        'accent'   => 'blue',
                        'featured' => false,
                        'items'    => [
                            ['name' => 'Flutter',    'icon' => 'flutter'],
                            ['name' => 'Dart', 'icon' => 'dart'],
                        ],
                    ],
                ];

                // Badge CSS classes by accent
                $accentColors = [
                    'blue'    => [
                        'iconBg'    => 'rgba(37,99,235,0.1)',
                        'iconBorder'=> 'rgba(37,99,235,0.2)',
                        'iconColor' => 'var(--color-accent-blue-light)',
                        'badge'     => 'badge-blue',
                    ],
                    'purple'  => [
                        'iconBg'    => 'rgba(139,92,246,0.1)',
                        'iconBorder'=> 'rgba(139,92,246,0.2)',
                        'iconColor' => 'var(--color-accent-purple-light)',
                        'badge'     => 'badge-purple',
                    ],
                    'cyan'    => [
                        'iconBg'    => 'rgba(6,182,212,0.1)',
                        'iconBorder'=> 'rgba(6,182,212,0.2)',
                        'iconColor' => '#22D3EE',
                        'badge'     => 'badge-cyan',
                    ],
                    'neutral' => [
                        'iconBg'    => 'rgba(255,255,255,0.05)',
                        'iconBorder'=> 'rgba(255,255,255,0.08)',
                        'iconColor' => 'var(--color-text-secondary)',
                        'badge'     => 'badge-neutral',
                    ],
                ];
            @endphp

            @foreach($categories as $category)
                @php
                    $colors = $accentColors[$category['accent']];
                @endphp

                <div class="reveal rounded-2xl border p-5 lg:p-6 card-hover {{ $category['featured'] ? 'md:col-span-2' : '' }}"
                    style="background: var(--color-bg-surface); border-color: {{ $category['featured'] ? 'rgba(37,99,235,0.2)' : 'var(--color-border-default)' }};">

                    {{-- Category Header --}}
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg flex-shrink-0"
                            style="background: {{ $colors['iconBg'] }}; border: 1px solid {{ $colors['iconBorder'] }};">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="color: {{ $colors['iconColor'] }};">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $category['icon'] }}"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold" style="color: var(--color-text-primary);">
                                {{ $category['title'] }}
                            </h3>
                            @if($category['featured'])
                                <span class="text-xs font-medium" style="color: var(--color-accent-blue-light);">
                                    Primary Focus
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Technology Items --}}
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($category['items'] as $tech)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-lg border transition-all duration-200 group"
                                style="background: var(--color-bg-elevated); border-color: var(--color-border-subtle);"
                                onmouseover="this.style.borderColor='{{ $colors['iconBorder'] }}'; this.style.background='{{ $colors['iconBg'] }}';"
                                onmouseout="this.style.borderColor='var(--color-border-subtle)'; this.style.background='var(--color-bg-elevated)';"
                            >
                                {{-- Tech icon placeholder --}}
                                <span class="flex items-center justify-center w-6 h-6 rounded flex-shrink-0">
                                    @switch($tech['icon'])
                                        @case('html5')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#E34F26" aria-hidden="true">
                                                <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.071-.757.541-6.03.088-.967H5.878l.207 2.335.139 1.544h7.044l-.294 3.084-5.158-.002-.018.021-.194 2.153-.024.264h5.412l-.45 4.835-2.558.698-2.552-.704-.163-1.828h-2.49l.321 3.602 4.909 1.37.1-.028 4.861-1.342.676-7.464h-7.776z"/>
                                            </svg>
                                            @break
                                        @case('css3')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#1572B6" aria-hidden="true">
                                                <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm17.09 4.413L5.41 4.41l.213 2.622 10.125.002-.255 2.716h-6.64l.24 2.573h6.182l-.366 3.523-2.91.804-2.956-.81-.188-2.11h-2.61l.29 3.855L12 19.002l5.355-1.12.818-9.063H7.57L7.332 6.47h12.272l-.301 2.355z"/>
                                            </svg>
                                            @break
                                        @case('javascript')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#F7DF1E" aria-hidden="true">
                                                <path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.405-.6-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z"/>
                                            </svg>
                                            @break
                                        @case('tailwind')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#06B6D4" aria-hidden="true">
                                                <path d="M12.001 4.8c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624C13.666 10.618 15.027 12 18.001 12c3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C16.337 6.182 14.976 4.8 12.001 4.8zm-6 7.2c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624 1.177 1.194 2.538 2.576 5.512 2.576 3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C10.337 13.382 8.976 12 6.001 12z"/>
                                            </svg>
                                            @break
                                        @case('blade')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#FF2D20" aria-hidden="true">
                                                <path d="M23.643 5.43a.5.5 0 01.033.826l-11.5 9a.5.5 0 01-.353.144H11.5a.5.5 0 01-.353-.853l11.5-9a.5.5 0 01.676.03zM.357 18.57a.5.5 0 01-.033-.826l11.5-9A.5.5 0 0112.177 8.6H12.5a.5.5 0 01.353.853l-11.5 9a.5.5 0 01-.676-.03z"/>
                                            </svg>
                                            @break
                                        @case('php')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#777BB4" aria-hidden="true">
                                                <path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.285.164H5.357l-.327 1.681H3.652l1.23-6.326h2.65c.797 0 1.378.209 1.744.628.366.418.476 1.002.33 1.752a2.836 2.836 0 01-.866 1.55zm6.077-2.19h-1.834l-.394 2.014c-.049.251-.03.432.058.544.088.112.263.168.526.168h.853l-.249 1.276h-1.212c-.556 0-.947-.142-1.172-.424-.225-.283-.267-.716-.125-1.3l.457-2.336h-.662l.235-1.207h.662l.279-1.433h1.398l-.279 1.433h1.834l-.375 1.265zm4.096 1.638c-.262.253-.577.44-.921.555-.339.11-.77.166-1.292.166h-1.185l-.327 1.682h-1.378l1.23-6.326h2.649c.797 0 1.378.209 1.744.628.366.419.476 1.002.33 1.752a2.836 2.836 0 01-.85 1.543zm-.793-1.588c.092-.47.05-.8-.126-.99-.175-.19-.524-.285-1.047-.285h-.944l-.515 2.642h.838c.556 0 .97-.104 1.242-.313.272-.21.455-.559.552-1.054z"/>
                                            </svg>
                                            @break
                                        @case('laravel')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#FF2D20" aria-hidden="true">
                                                <path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.009.024-.024.039-.032h.001L4.89.044a.377.377 0 01.377 0L9.63 2.673h.002c.015.009.026.023.038.033.013.009.028.017.038.028.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.011.01-.021.013-.032.007-.02.014-.04.024-.059.007-.012.018-.022.025-.033.012-.015.021-.03.033-.043.013-.012.025-.02.038-.03.014-.01.024-.024.038-.034h.001l4.363-2.507a.376.376 0 01.377 0l4.36 2.507a.322.322 0 01.04.033c.012.01.025.018.036.027.013.014.022.03.034.045.008.012.019.021.024.033.011.02.018.04.024.06.006.01.012.021.015.032.008.031.013.065.013.098z"/>
                                            </svg>
                                            @break
                                        @case('mysql')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#4479A1" aria-hidden="true">
                                                <path d="M16.405 5.501c-.115 0-.193.014-.274.033v.013h.014c.054.104.146.18.214.273.054.107.1.214.154.32l.014-.015c.094-.066.14-.172.14-.333-.04-.047-.046-.094-.08-.14-.04-.067-.126-.1-.18-.153zM5.77 18.695h-.927a50.854 50.854 0 00-.27-4.41h-.008l-1.41 4.41H2.45l-1.4-4.41h-.01a72.892 72.892 0 00-.195 4.41H0c.055-1.966.192-3.81.398-5.555h1.15l1.335 4.064h.008l1.347-4.064h1.095c.242 2.015.384 3.86.437 5.555zM23.818 18.04c-.09.283-.36.476-.66.556-.3.08-.62.08-.917.044a3.313 3.313 0 01-.92-.324c-.307-.162-.563-.38-.8-.62l.447-.3c.168.14.34.26.527.35.19.09.397.16.618.19.11.014.236.012.33-.06.093-.07.1-.2.047-.3-.056-.11-.16-.17-.264-.22a3.085 3.085 0 00-.637-.232c-.224-.066-.448-.16-.632-.313-.186-.152-.32-.368-.347-.62-.033-.3.09-.586.3-.79.21-.204.49-.318.78-.38.287-.06.588-.05.876.02.26.06.5.17.713.33l-.395.364a1.676 1.676 0 00-.46-.23c-.166-.05-.347-.07-.516-.045-.112.016-.22.064-.293.154-.074.09-.066.22-.01.313.057.09.157.14.254.18.187.08.387.13.58.2.247.09.5.2.7.38.198.183.33.43.337.714.01.144-.02.287-.076.42z"/>
                                            </svg>
                                            @break
                                        @case('firebase')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#FFCA28" aria-hidden="true">
                                                <path d="M3.89 15.672L6.255.461A.542.542 0 017.27.288l2.543 4.771zm16.794 3.692l-2.25-14a.54.54 0 00-.919-.295L3.316 19.365l7.856 4.427a1.621 1.621 0 001.588 0zM14.3 7.147l-1.82-3.482a.542.542 0 00-.96 0L3.53 17.984z"/>
                                            </svg>
                                            @break
                                        @case('git')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#F05032" aria-hidden="true">
                                                <path d="M23.546 10.93L13.067.452c-.604-.603-1.582-.603-2.188 0L8.708 2.627l2.76 2.76a1.838 1.838 0 012.4 2.345l2.66 2.66a1.838 1.838 0 11-1.1 1.025l-2.48-2.48v6.53a1.838 1.838 0 11-1.51-.048V8.792a1.838 1.838 0 01-.998-2.41L7.636 3.573.45 10.76c-.6.605-.6 1.584 0 2.189l10.48 10.477c.604.604 1.582.604 2.186 0l10.43-10.43c.605-.603.605-1.582 0-2.186"/>
                                            </svg>
                                            @break
                                        @case('github')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="currentColor" aria-hidden="true" style="color: var(--color-text-secondary);">
                                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                            </svg>
                                            @break
                                        @case('vscode')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#007ACC" aria-hidden="true">
                                                <path d="M23.15 2.587L18.21.21a1.494 1.494 0 00-1.705.29l-9.46 8.63-4.12-3.128a.999.999 0 00-1.276.057L.327 7.261A1 1 0 00.326 8.74L3.899 12 .326 15.26a1 1 0 00.001 1.479L1.65 17.94a.999.999 0 001.276.057l4.12-3.128 9.46 8.63a1.492 1.492 0 001.704.29l4.942-2.377A1.5 1.5 0 0024 20.06V3.939a1.5 1.5 0 00-.85-1.352zm-5.146 14.861L10.826 12l7.178-5.448v10.896z"/>
                                            </svg>
                                            @break
                                        @case('figma')
                                            <svg viewBox="0 0 24 24" class="w-5 h-5" aria-hidden="true">
                                                <path d="M15.852 8.981h-4.588V0h4.588c2.476 0 4.49 2.014 4.49 4.49s-2.014 4.491-4.49 4.491z" fill="#A259FF"/>
                                                <path d="M8.148 24c2.476 0 4.49-2.014 4.49-4.49V15.02H8.148c-2.476 0-4.49 2.014-4.49 4.49s2.014 4.49 4.49 4.49z" fill="#0ACF83"/>
                                                <path d="M8.148 15.02h4.588V8.98H8.148c-2.476 0-4.49 2.014-4.49 4.49s2.014 4.49 4.49 4.49z" fill="#A259FF"/>
                                                <path d="M8.148 8.981h4.588V0H8.148c-2.476 0-4.49 2.014-4.49 4.49s2.014 4.491 4.49 4.491z" fill="#F24E1E"/>
                                                <path d="M15.852 15.02c2.476 0 4.49-2.014 4.49-4.49s-2.014-4.49-4.49-4.49-4.49 2.014-4.49 4.49 2.014 4.49 4.49 4.49z" fill="#FF7262"/>
                                            </svg>
                                            @break
                                        @default
                                            <span class="w-5 h-5 rounded bg-white/10"></span>
                                    @endswitch
                                </span>
                                <span class="text-sm font-medium" style="color: var(--color-text-primary);">
                                    {{ $tech['name'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
