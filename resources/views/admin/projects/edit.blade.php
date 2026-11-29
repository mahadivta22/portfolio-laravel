@extends('admin.layouts.app')

@section('title', 'Edit Project')
@section('page_title', 'Edit Project')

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
        <div class="min-w-0">
            <h1 class="text-xl font-extrabold text-white">Edit Project</h1>
            <p class="text-xs text-slate-400 truncate">{{ $project->title }}</p>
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

    @php
        $techValue = old('technologies');
        if ($techValue === null) {
            $techValue = is_array($project->technologies) ? implode(', ', $project->technologies) : '';
        }
    @endphp

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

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
                <input type="text" name="title" value="{{ old('title', $project->title) }}" id="project-title"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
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
                    <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" id="project-slug"
                        class="flex-1 px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all font-mono"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>
                @error('slug')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Category <span class="text-rose-400">*</span>
                    </label>
                    @php
                        $selectedCategory = old('category', $project->category);
                        $categoryOptions = collect($categories)->push($selectedCategory)->filter()->unique();
                    @endphp
                    <select name="category"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                        @foreach($categoryOptions as $category)
                            <option value="{{ $category }}" {{ $selectedCategory === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Role</label>
                    <input type="text" name="role" value="{{ old('role', $project->role) }}"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Project Date</label>
                    <input type="text" name="project_date" value="{{ old('project_date', $project->project_date) }}"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Short Description</label>
                <textarea name="short_description" rows="2"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all resize-none"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">{{ old('short_description', $project->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Full Description</label>
                <textarea name="description" rows="5"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all resize-y"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">{{ old('description', $project->description) }}</textarea>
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
                <input type="text" name="technologies" value="{{ $techValue }}"
                    placeholder="e.g. Laravel, PHP, Tailwind CSS, MySQL"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <p class="text-[11px] text-slate-500 mt-1">Separate multiple technologies with commas.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">GitHub Repository URL</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Live Demo URL</label>
                    <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>
            </div>
        </div>

        {{-- Media --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Project Media
            </h2>

            @if($project->thumbnail_url)
                <div class="space-y-2">
                    <p class="text-xs font-semibold text-slate-400">Current Thumbnail</p>
                    <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}"
                        class="max-h-40 rounded-xl border object-contain"
                        style="border-color: var(--color-border-subtle);">
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    {{ $project->thumbnail ? 'Replace Thumbnail' : 'Upload Thumbnail' }}
                </label>
                <div class="relative border-2 border-dashed rounded-xl p-6 text-center cursor-pointer hover:border-blue-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('project_thumbnail').click()">
                    <div id="thumbnail-preview-container" class="hidden mb-3">
                        <img id="thumbnail-preview" src="" alt="Thumbnail preview" class="max-h-36 mx-auto rounded-lg object-contain">
                    </div>
                    <div id="thumbnail-upload-hint">
                        <p class="text-xs text-slate-400">Click to select a new thumbnail image</p>
                        <p class="text-[11px] text-slate-500 mt-1">JPG, JPEG, PNG, WebP — Max 4MB</p>
                    </div>
                    <input type="file" id="project_thumbnail" name="thumbnail"
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="hidden" onchange="previewThumbnail(this)">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Add Gallery Screenshots</label>
                <div class="relative border-2 border-dashed rounded-xl p-6 text-center cursor-pointer hover:border-purple-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('project_gallery').click()">
                    <div id="gallery-count-display" class="hidden mb-2 text-xs text-purple-400 font-medium"></div>
                    <p class="text-xs text-slate-400">Click to upload additional gallery images</p>
                    <p class="text-[11px] text-slate-500 mt-1">JPG, JPEG, PNG, WebP — Max 5MB each</p>
                    <input type="file" id="project_gallery" name="gallery[]" multiple
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="hidden" onchange="showGalleryCount(this)">
                </div>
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
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Status</label>
                    <select name="status"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                        <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft — Hidden</option>
                        <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published — Live</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Display Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}" min="0" max="9999"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>

                <div class="pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="featured" value="1" {{ old('featured', $project->featured) ? 'checked' : '' }}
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
                Update Project
            </button>
        </div>
    </form>

    {{-- Existing Gallery Images (Separate Section to avoid nested forms) --}}
    @if($project->galleries->isNotEmpty())
        <div class="rounded-2xl border p-5 sm:p-6 space-y-4"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Existing Gallery Images ({{ $project->galleries->count() }})
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($project->galleries as $gallery)
                    <div class="rounded-xl border overflow-hidden group relative"
                        style="background: var(--color-bg-base); border-color: var(--color-border-subtle);">
                        <img src="{{ $gallery->image_url }}" alt="Gallery image" class="w-full h-28 object-cover">
                        <form method="POST" action="{{ route('admin.projects.gallery.destroy', [$project, $gallery]) }}"
                            class="p-2 border-t flex justify-end"
                            style="border-color: var(--color-border-subtle);">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-[11px] font-semibold text-rose-400 hover:text-rose-300 transition-colors">
                                Remove
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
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
