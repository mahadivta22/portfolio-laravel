@extends('admin.layouts.app')

@section('title', 'Add Project')
@section('page_title', 'Add Project')

@section('content')
<div class="max-w-4xl space-y-6">

    {{-- Page Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.projects.index') }}"
            class="p-2 rounded-xl border text-slate-400 hover:text-white hover:bg-white/5 transition-colors"
            style="border-color: var(--color-border-subtle);">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-extrabold text-white">Add New Project</h1>
            <p class="text-xs text-slate-400">Create a new project showcase with details, stack tags, and media.</p>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="p-4 rounded-xl border text-sm"
            style="background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.3); color: #F87171;">
            <p class="font-semibold mb-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
                Please fix the following errors:
            </p>
            <ul class="list-disc list-inside space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Basic Information --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Project Information
            </h2>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    Project Title <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" id="project-title"
                    placeholder="e.g. Senaraya — Guitar Store Website"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                @error('title')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    Slug <span class="text-rose-400">*</span>
                </label>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 flex-shrink-0">/projects/</span>
                    <input type="text" name="slug" value="{{ old('slug') }}" id="project-slug"
                        placeholder="senaraya-guitar-store"
                        class="flex-1 px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all font-mono"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Auto-generated from title. Can be customized.</p>
                @error('slug')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Category <span class="text-rose-400">*</span>
                    </label>
                    <select name="category"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Role</label>
                    <input type="text" name="role" value="{{ old('role') }}"
                        placeholder="e.g. Full-Stack Developer"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    @error('role')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Project Date</label>
                    <input type="text" name="project_date" value="{{ old('project_date') }}"
                        placeholder="e.g. 2026-11 or Nov 2026"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    @error('project_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Short Description</label>
                <textarea name="short_description" rows="2"
                    placeholder="Concise summary shown on project cards..."
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all resize-none"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">{{ old('short_description') }}</textarea>
                @error('short_description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Full Description</label>
                <textarea name="description" rows="5"
                    placeholder="Detailed project overview, architecture, challenges solved, and outcomes..."
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all resize-y"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Tech Stack & Links --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Technologies &amp; Links
            </h2>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Technologies Used</label>
                <input type="text" name="technologies" value="{{ old('technologies') }}"
                    placeholder="e.g. Laravel, PHP, Tailwind CSS, MySQL"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <p class="text-[11px] text-slate-500 mt-1">Separate multiple technologies with commas.</p>
                @error('technologies')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">GitHub Repository URL</label>
                    <input type="url" name="github_url" value="{{ old('github_url') }}"
                        placeholder="https://github.com/username/repo"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    @error('github_url')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Live Demo URL</label>
                    <input type="url" name="demo_url" value="{{ old('demo_url') }}"
                        placeholder="https://example.com"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    @error('demo_url')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Media Uploads --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Project Media
            </h2>

            {{-- Thumbnail --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Project Thumbnail</label>
                <div class="relative border-2 border-dashed rounded-xl p-6 text-center cursor-pointer hover:border-blue-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('project_thumbnail').click()">
                    <div id="thumbnail-preview-container" class="hidden mb-3">
                        <img id="thumbnail-preview" src="" alt="Thumbnail preview" class="max-h-36 mx-auto rounded-lg object-contain">
                    </div>
                    <div id="thumbnail-upload-hint">
                        <svg class="w-8 h-8 text-slate-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                        </svg>
                        <p class="text-xs text-slate-400">Click to upload thumbnail image</p>
                        <p class="text-[11px] text-slate-500 mt-1">JPG, JPEG, PNG, WebP — Max 4MB</p>
                    </div>
                    <input type="file" id="project_thumbnail" name="thumbnail"
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="hidden" onchange="previewThumbnail(this)">
                </div>
                @error('thumbnail')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gallery Images --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Gallery Screenshots (Multiple)</label>
                <div class="relative border-2 border-dashed rounded-xl p-6 text-center cursor-pointer hover:border-purple-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('project_gallery').click()">
                    <div id="gallery-count-display" class="hidden mb-2 text-xs text-purple-400 font-medium"></div>
                    <svg class="w-8 h-8 text-slate-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                    </svg>
                    <p class="text-xs text-slate-400">Click to select one or more gallery screenshots</p>
                    <p class="text-[11px] text-slate-500 mt-1">JPG, JPEG, PNG, WebP — Max 5MB each</p>
                    <input type="file" id="project_gallery" name="gallery[]" multiple
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="hidden" onchange="showGalleryCount(this)">
                </div>
                @error('gallery.*')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Publishing Settings --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Publishing Settings
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Status <span class="text-rose-400">*</span>
                    </label>
                    <select name="status"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft — Hidden</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published — Live</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Display Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="9999"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>

                <div class="pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-600 bg-slate-900 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs font-semibold text-slate-200">Feature on Home Page</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
            <a href="{{ route('admin.projects.index') }}"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl border text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors text-center"
                style="border-color: var(--color-border-default);">
                Cancel
            </a>
            <button type="submit"
                class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-sm font-bold text-white transition-all duration-200 hover:opacity-90 shadow-md"
                style="background: var(--gradient-primary);">
                Save Project
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('project-title')?.addEventListener('input', function () {
    const slugField = document.getElementById('project-slug');
    if (slugField && !slugField._manuallyEdited) {
        slugField.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
});

document.getElementById('project-slug')?.addEventListener('input', function () {
    this._manuallyEdited = this.value.length > 0;
});

function previewThumbnail(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('thumbnail-preview').src = e.target.result;
            document.getElementById('thumbnail-preview-container').classList.remove('hidden');
            document.getElementById('thumbnail-upload-hint').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function showGalleryCount(input) {
    if (input.files && input.files.length > 0) {
        const display = document.getElementById('gallery-count-display');
        display.textContent = input.files.length + ' image(s) selected';
        display.classList.remove('hidden');
    }
}
</script>
@endpush
