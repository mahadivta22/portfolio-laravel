@extends('admin.layouts.app')

@section('title', 'Add Certificate')
@section('page_title', 'Add Certificate')

@section('content')
<div class="max-w-4xl space-y-6">

    {{-- Page Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.certificates.index') }}"
            class="p-2 rounded-xl border text-slate-400 hover:text-white hover:bg-white/5 transition-colors"
            style="border-color: var(--color-border-subtle);">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-extrabold text-white">Add New Certificate</h1>
            <p class="text-xs text-slate-400">Fill in the details to add a new certificate to your portfolio.</p>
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

    <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data"
        class="space-y-5">
        @csrf

        {{-- Certificate Information --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Certificate Information
            </h2>

            {{-- Title --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    Certificate Title <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}"
                    id="cert-title"
                    placeholder="e.g. AWS Certified Solutions Architect"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('title') border-rose-500/50 @enderror"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                @error('title')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Slug --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    Slug <span class="text-rose-400">*</span>
                </label>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 flex-shrink-0">/certificates/</span>
                    <input type="text" name="slug" value="{{ old('slug') }}"
                        id="cert-slug"
                        placeholder="aws-certified-solutions-architect"
                        class="flex-1 px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all font-mono @error('slug') border-rose-500/50 @enderror"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Auto-generated from title. Can be customized.</p>
                @error('slug')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Issuer --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    Issuer / Organization <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="issuer" value="{{ old('issuer') }}"
                    placeholder="e.g. Amazon Web Services, Google, Coursera"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('issuer') border-rose-500/50 @enderror"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                @error('issuer')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Description</label>
                <textarea name="description" rows="4"
                    placeholder="Briefly describe what this certificate represents, the skills it validates, or how it was earned..."
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all resize-none @error('description') border-rose-500/50 @enderror"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Issue Date --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Issue Date</label>
                <input type="date" name="issue_date" value="{{ old('issue_date') }}"
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('issue_date') border-rose-500/50 @enderror"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                @error('issue_date')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Credential Information --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Credential Information
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Credential ID --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Credential ID</label>
                    <input type="text" name="credential_id" value="{{ old('credential_id') }}"
                        placeholder="e.g. ABCD-1234-EFGH"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 font-mono outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('credential_id') border-rose-500/50 @enderror"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    @error('credential_id')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Credential URL --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Credential URL</label>
                    <input type="url" name="credential_url" value="{{ old('credential_url') }}"
                        placeholder="https://www.credly.com/badges/..."
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('credential_url') border-rose-500/50 @enderror"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    @error('credential_url')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Certificate Media --}}
        <div class="rounded-2xl border p-5 sm:p-6 space-y-5"
            style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono border-b pb-3"
                style="border-color: var(--color-border-subtle);">
                Certificate Media
            </h2>

            {{-- Certificate Image Upload --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Certificate Image</label>
                <div class="relative border-2 border-dashed rounded-xl p-6 text-center cursor-pointer hover:border-blue-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('certificate_image').click()">
                    <div id="image-preview-container" class="hidden mb-3">
                        <img id="image-preview" src="" alt="Preview"
                            class="max-h-32 mx-auto rounded-lg object-contain">
                    </div>
                    <div id="image-upload-hint">
                        <svg class="w-8 h-8 text-slate-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                        </svg>
                        <p class="text-xs text-slate-400">Click to upload certificate image</p>
                        <p class="text-[11px] text-slate-500 mt-1">JPG, JPEG, PNG, WebP — Max 4MB</p>
                    </div>
                    <input type="file" id="certificate_image" name="certificate_image"
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="hidden"
                        onchange="previewImage(this)">
                </div>
                @error('certificate_image')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Certificate PDF Upload --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Certificate PDF</label>
                <div class="relative border-2 border-dashed rounded-xl p-6 text-center cursor-pointer hover:border-purple-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('certificate_file').click()">
                    <div id="pdf-name-display" class="hidden mb-2 text-xs text-purple-400 font-medium"></div>
                    <svg class="w-8 h-8 text-slate-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <p class="text-xs text-slate-400">Click to upload certificate PDF</p>
                    <p class="text-[11px] text-slate-500 mt-1">PDF only — Max 10MB</p>
                    <input type="file" id="certificate_file" name="certificate_file"
                        accept=".pdf,application/pdf"
                        class="hidden"
                        onchange="showPdfName(this)">
                </div>
                @error('certificate_file')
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

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Status --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Status <span class="text-rose-400">*</span>
                    </label>
                    <select name="status"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('status') border-rose-500/50 @enderror"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                            Draft — Not visible to public
                        </option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>
                            Published — Visible to public
                        </option>
                    </select>
                    @error('status')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sort Order --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Display Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                        min="0" max="9999"
                        class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                    <p class="text-[11px] text-slate-500 mt-1">Lower number = displayed first.</p>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
            <a href="{{ route('admin.certificates.index') }}"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl border text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors text-center"
                style="border-color: var(--color-border-default);">
                Cancel
            </a>
            <button type="submit"
                class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-sm font-bold text-white transition-all duration-200 hover:opacity-90 shadow-md"
                style="background: var(--gradient-primary);">
                Save Certificate
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Auto-generate slug from title
document.getElementById('cert-title')?.addEventListener('input', function() {
    const slugField = document.getElementById('cert-slug');
    if (!slugField._manuallyEdited) {
        slugField.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
});

document.getElementById('cert-slug')?.addEventListener('input', function() {
    this._manuallyEdited = this.value.length > 0;
});

// Image preview
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview-container').classList.remove('hidden');
            document.getElementById('image-upload-hint').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// PDF name display
function showPdfName(input) {
    if (input.files && input.files[0]) {
        const display = document.getElementById('pdf-name-display');
        display.textContent = '📄 ' + input.files[0].name;
        display.classList.remove('hidden');
    }
}
</script>
@endpush
