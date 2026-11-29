@extends('admin.layouts.app')

@section('title', 'Edit Certificate')
@section('page_title', 'Edit Certificate')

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
            <h1 class="text-xl font-extrabold text-white">Edit Certificate</h1>
            <p class="text-xs text-slate-400 truncate max-w-sm">{{ $certificate->title }}</p>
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

    <form method="POST" action="{{ route('admin.certificates.update', $certificate) }}" enctype="multipart/form-data"
        class="space-y-5">
        @csrf
        @method('PUT')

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
                <input type="text" name="title" value="{{ old('title', $certificate->title) }}"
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
                    <input type="text" name="slug" value="{{ old('slug', $certificate->slug) }}"
                        id="cert-slug"
                        class="flex-1 px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all font-mono @error('slug') border-rose-500/50 @enderror"
                        style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                </div>
                @error('slug')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Issuer --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    Issuer / Organization <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="issuer" value="{{ old('issuer', $certificate->issuer) }}"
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
                    placeholder="Briefly describe what this certificate represents..."
                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all resize-none @error('description') border-rose-500/50 @enderror"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">{{ old('description', $certificate->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Issue Date --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Issue Date</label>
                <input type="date" name="issue_date"
                    value="{{ old('issue_date', $certificate->issue_date?->format('Y-m-d')) }}"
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
                    <input type="text" name="credential_id"
                        value="{{ old('credential_id', $certificate->credential_id) }}"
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
                    <input type="url" name="credential_url"
                        value="{{ old('credential_url', $certificate->credential_url) }}"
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

            {{-- Certificate Image --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Certificate Image</label>

                {{-- Current image if exists --}}
                @if($certificate->certificate_image_url)
                    <div class="mb-3 p-3 rounded-xl border flex items-center gap-3"
                        style="background: rgba(255,255,255,0.03); border-color: var(--color-border-subtle);">
                        <img src="{{ $certificate->certificate_image_url }}"
                            alt="Current certificate image"
                            class="w-16 h-16 rounded-lg object-cover border border-white/10">
                        <div>
                            <p class="text-xs text-slate-300 font-medium">Current image</p>
                            <p class="text-[11px] text-slate-500">Upload a new image to replace it.</p>
                        </div>
                    </div>
                @endif

                <div class="relative border-2 border-dashed rounded-xl p-5 text-center cursor-pointer hover:border-blue-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('certificate_image').click()">
                    <div id="image-preview-container" class="hidden mb-3">
                        <img id="image-preview" src="" alt="New preview"
                            class="max-h-28 mx-auto rounded-lg object-contain">
                    </div>
                    <div id="image-upload-hint">
                        <svg class="w-7 h-7 text-slate-500 mx-auto mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/>
                        </svg>
                        <p class="text-xs text-slate-400">
                            {{ $certificate->certificate_image ? 'Click to replace image' : 'Click to upload certificate image' }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">JPG, JPEG, PNG, WebP — Max 4MB</p>
                    </div>
                    <input type="file" id="certificate_image" name="certificate_image"
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="hidden" onchange="previewImage(this)">
                </div>
                @error('certificate_image')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Certificate PDF --}}
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Certificate PDF</label>

                {{-- Current PDF if exists --}}
                @if($certificate->certificate_file_url)
                    <div class="mb-3 p-3 rounded-xl border flex items-center justify-between gap-3"
                        style="background: rgba(255,255,255,0.03); border-color: var(--color-border-subtle);">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-slate-300 font-medium">Current PDF on file</p>
                                <p class="text-[11px] text-slate-500">Upload a new PDF to replace it.</p>
                            </div>
                        </div>
                        <a href="{{ $certificate->certificate_file_url }}" target="_blank"
                            class="text-xs px-2.5 py-1 rounded-lg border text-purple-400 hover:bg-purple-500/10 transition-colors flex-shrink-0"
                            style="border-color: rgba(139,92,246,0.3);">
                            View PDF ↗
                        </a>
                    </div>
                @endif

                <div class="relative border-2 border-dashed rounded-xl p-5 text-center cursor-pointer hover:border-purple-500/50 transition-colors"
                    style="border-color: var(--color-border-default);"
                    onclick="document.getElementById('certificate_file').click()">
                    <div id="pdf-name-display" class="hidden mb-2 text-xs text-purple-400 font-medium"></div>
                    <svg class="w-7 h-7 text-slate-500 mx-auto mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <p class="text-xs text-slate-400">
                        {{ $certificate->certificate_file ? 'Click to replace PDF' : 'Click to upload certificate PDF' }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-0.5">PDF only — Max 10MB</p>
                    <input type="file" id="certificate_file" name="certificate_file"
                        accept=".pdf,application/pdf"
                        class="hidden" onchange="showPdfName(this)">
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
                        <option value="draft" {{ old('status', $certificate->status) === 'draft' ? 'selected' : '' }}>
                            Draft — Not visible to public
                        </option>
                        <option value="published" {{ old('status', $certificate->status) === 'published' ? 'selected' : '' }}>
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
                    <input type="number" name="sort_order"
                        value="{{ old('sort_order', $certificate->sort_order) }}"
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
                Update Certificate
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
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

function showPdfName(input) {
    if (input.files && input.files[0]) {
        const display = document.getElementById('pdf-name-display');
        display.textContent = '📄 ' + input.files[0].name;
        display.classList.remove('hidden');
    }
}
</script>
@endpush
