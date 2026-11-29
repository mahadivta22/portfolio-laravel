@extends('admin.layouts.app')

@section('title', 'Certificates Management')
@section('page_title', 'Certificates')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Certificates Management
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Manage your certificates, training, and credentials.
            </p>
        </div>
        <a href="{{ route('admin.certificates.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 shadow-md flex-shrink-0"
            style="background: var(--gradient-primary);">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Add Certificate</span>
        </a>
    </div>

    {{-- Error Messages --}}
    @if(session('error'))
        <div class="p-4 rounded-xl border flex items-center gap-2 text-sm"
            style="background: rgba(239,68,68,0.1); border-color: rgba(239,68,68,0.3); color: #F87171;">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Stats Row --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-white">{{ $counts['all'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Total</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-emerald-400">{{ $counts['published'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Published</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-amber-400">{{ $counts['draft'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Draft</p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <form method="GET" action="{{ route('admin.certificates.index') }}"
        class="rounded-2xl border p-4 sm:p-5"
        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
        <div class="flex flex-col sm:flex-row gap-3">
            {{-- Search --}}
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by title, issuer, credential ID..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-200 placeholder-slate-500 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                    style="background: var(--color-bg-base); border-color: var(--color-border-default);">
            </div>

            {{-- Status Filter --}}
            <select name="status"
                class="px-3 py-2.5 rounded-xl border text-sm text-slate-300 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <option value="">All Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>

            {{-- Issuer Filter --}}
            <select name="issuer"
                class="px-3 py-2.5 rounded-xl border text-sm text-slate-300 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <option value="">All Issuers</option>
                @foreach($issuers as $iss)
                    <option value="{{ $iss }}" {{ request('issuer') === $iss ? 'selected' : '' }}>
                        {{ $iss }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 flex-shrink-0"
                style="background: rgba(37,99,235,0.8);">
                Filter
            </button>

            @if(request()->hasAny(['search','status','issuer']))
                <a href="{{ route('admin.certificates.index') }}"
                    class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white border border-white/10 hover:bg-white/5 transition-all flex-shrink-0 flex items-center">
                    Clear
                </a>
            @endif
        </div>
    </form>

    {{-- Certificates Table --}}
    <div class="rounded-2xl border overflow-hidden" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
        @if($certificates->isEmpty())
            {{-- Empty State --}}
            <div class="py-20 px-6 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center border mb-4 shadow-inner"
                    style="background: rgba(245,158,11,0.08); border-color: rgba(245,158,11,0.2);">
                    <svg class="w-8 h-8 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-white mb-1">No certificates found</h3>
                <p class="text-xs text-slate-400 mb-5 max-w-xs">
                    @if(request()->hasAny(['search','status','issuer']))
                        No certificates match your current filters. Try adjusting or clearing filters.
                    @else
                        You haven't added any certificates yet. Start by adding your first certificate.
                    @endif
                </p>
                <a href="{{ route('admin.certificates.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white"
                    style="background: var(--gradient-primary);">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add First Certificate
                </a>
            </div>
        @else
            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left" style="border-color: var(--color-border-subtle);">
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Certificate</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden md:table-cell">Issuer</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden lg:table-cell">Issue Date</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden xl:table-cell">Credential ID</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden sm:table-cell">Updated</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="divide-color: var(--color-border-subtle);">
                        @foreach($certificates as $cert)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                {{-- Certificate Image + Title --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0 border"
                                            style="background: rgba(245,158,11,0.08); border-color: var(--color-border-subtle);">
                                            @if($cert->certificate_image_url)
                                                <img src="{{ $cert->certificate_image_url }}"
                                                    alt="{{ $cert->title }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004 0V5.25a2.25 2.25 0 00-2.25-2.25h-1.5a2.25 2.25 0 00-2.25 2.25v9"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-white text-sm truncate max-w-[200px]">{{ $cert->title }}</p>
                                            <p class="text-xs text-slate-500 md:hidden mt-0.5">{{ $cert->issuer }}</p>
                                        </div>
                                    </div>
                                </td>
                                {{-- Issuer --}}
                                <td class="px-5 py-4 hidden md:table-cell">
                                    <span class="text-xs text-slate-300">{{ $cert->issuer }}</span>
                                </td>
                                {{-- Issue Date --}}
                                <td class="px-5 py-4 hidden lg:table-cell">
                                    <span class="text-xs text-slate-400">{{ $cert->formatted_issue_date }}</span>
                                </td>
                                {{-- Credential ID --}}
                                <td class="px-5 py-4 hidden xl:table-cell">
                                    @if($cert->credential_id)
                                        <span class="text-xs font-mono text-slate-400 truncate max-w-[120px] inline-block">{{ $cert->credential_id }}</span>
                                    @else
                                        <span class="text-xs text-slate-600">—</span>
                                    @endif
                                </td>
                                {{-- Status --}}
                                <td class="px-5 py-4">
                                    @if($cert->status === 'published')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                            style="background: rgba(16,185,129,0.12); color: #34D399; border: 1px solid rgba(16,185,129,0.25);">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                            style="background: rgba(245,158,11,0.12); color: #FBBF24; border: 1px solid rgba(245,158,11,0.25);">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                {{-- Updated --}}
                                <td class="px-5 py-4 hidden sm:table-cell">
                                    <span class="text-xs text-slate-500">{{ $cert->updated_at->format('d M Y') }}</span>
                                </td>
                                {{-- Actions --}}
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        {{-- View public link (if published) --}}
                                        @if($cert->isPublished())
                                            <a href="{{ route('certificates.show', $cert) }}"
                                                target="_blank"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 transition-colors"
                                                title="View on public site">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                                </svg>
                                            </a>
                                        @endif
                                        {{-- Edit --}}
                                        <a href="{{ route('admin.certificates.edit', $cert) }}"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-amber-400 hover:bg-amber-500/10 transition-colors"
                                            title="Edit certificate">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                        </a>
                                        {{-- Delete --}}
                                        <button type="button"
                                            onclick="confirmDelete('{{ $cert->id }}', '{{ addslashes($cert->title) }}')"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors"
                                            title="Delete certificate">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($certificates->hasPages())
                <div class="px-5 py-4 border-t" style="border-color: var(--color-border-subtle);">
                    {{ $certificates->links() }}
                </div>
            @endif
        @endif
    </div>

</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    aria-modal="true" role="dialog">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
    <div class="relative w-full max-w-sm rounded-2xl border p-6 shadow-2xl"
        style="background: #0F172A; border-color: var(--color-border-default);">
        <div class="flex items-start gap-4 mb-5">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                style="background: rgba(239,68,68,0.15);">
                <svg class="w-5 h-5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-white text-sm">Delete Certificate</h3>
                <p class="text-xs text-slate-400 mt-1">
                    Are you sure you want to delete
                    <strong id="delete-cert-name" class="text-white"></strong>?
                    This will permanently remove the certificate and its associated files.
                </p>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="closeDeleteModal()"
                class="flex-1 py-2 rounded-xl border text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-colors"
                style="border-color: var(--color-border-default);">
                Cancel
            </button>
            <form id="delete-form" method="POST" action="" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full py-2 rounded-xl text-sm font-semibold text-white transition-colors"
                    style="background: rgba(239,68,68,0.9);">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('delete-cert-name').textContent = name;
    document.getElementById('delete-form').action = `/admin/certificates/${id}`;
    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
});
</script>
@endpush
