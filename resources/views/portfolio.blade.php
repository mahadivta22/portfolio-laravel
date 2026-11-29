<x-layout.app>

    {{-- Hero Section --}}
    <x-sections.hero />

    {{-- About Me Section --}}
    <x-sections.about />

    {{-- Tech Stack & Skills Section --}}
    <x-sections.skills />

    {{-- Selected Projects Section --}}
    <x-sections.projects :projects="$projects ?? collect()" />

    {{-- Experience & Education Section --}}
    <x-sections.experience />

    {{-- Contact Section --}}
    <x-sections.contact />

</x-layout.app>
