@extends('admin.layouts.app')

@section('title', 'Projects Management')
@section('page_title', 'Projects')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Projects Management
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Manage your portfolio projects, case studies, thumbnails, and gallery screenshots.
            </p>
        </div>
        <a href="{{ route('admin.projects.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 shadow-md flex-shrink-0"
            style="background: var(--gradient-primary);">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Add Project</span>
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
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-white">{{ $counts['all'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Total Projects</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-emerald-400">{{ $counts['published'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Published</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-amber-400">{{ $counts['draft'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Draft</p>
        </div>
        <div class="rounded-2xl border p-4 text-center" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
            <p class="text-2xl font-extrabold text-blue-400">{{ $counts['featured'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Featured</p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <form method="GET" action="{{ route('admin.projects.index') }}"
        class="rounded-2xl border p-4 sm:p-5"
        style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
        <div class="flex flex-col lg:flex-row gap-3">
            {{-- Search --}}
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by title, category, or role..."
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

            {{-- Featured Filter --}}
            <select name="featured"
                class="px-3 py-2.5 rounded-xl border text-sm text-slate-300 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <option value="">All Visibility</option>
                <option value="1" {{ request('featured') === '1' ? 'selected' : '' }}>Featured Only</option>
                <option value="0" {{ request('featured') === '0' ? 'selected' : '' }}>Standard Only</option>
            </select>

            {{-- Category Filter --}}
            <select name="category"
                class="px-3 py-2.5 rounded-xl border text-sm text-slate-300 outline-none focus:ring-2 focus:ring-blue-500/50 transition-all"
                style="background: var(--color-bg-base); border-color: var(--color-border-default);">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 flex-shrink-0"
                style="background: rgba(37,99,235,0.85);">
                Filter
            </button>

            @if(request()->hasAny(['search', 'status', 'featured', 'category']) && (request('search') || request('status') || request('featured') !== null && request('featured') !== '' || request('category')))
                <a href="{{ route('admin.projects.index') }}"
                    class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white border border-white/10 hover:bg-white/5 transition-all flex-shrink-0 flex items-center justify-center">
                    Clear
                </a>
            @endif
        </div>
    </form>

    {{-- Projects Table --}}
    <div class="rounded-2xl border overflow-hidden" style="background: var(--color-bg-surface); border-color: var(--color-border-default);">
        @if($projects->isEmpty())
            <div class="py-20 px-6 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center border mb-4 shadow-inner"
                    style="background: rgba(37,99,235,0.08); border-color: rgba(37,99,235,0.2);">
                    <svg class="w-8 h-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-white mb-1">No projects found</h3>
                <p class="text-xs text-slate-400 mb-5 max-w-xs">
                    @if(request()->hasAny(['search', 'status', 'featured', 'category']))
                        No projects match your current filters. Try adjusting or clearing filters.
                    @else
                        You haven't added any projects yet. Start by adding your first portfolio project.
                    @endif
                </p>
                <a href="{{ route('admin.projects.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white"
                    style="background: var(--gradient-primary);">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add First Project
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left" style="border-color: var(--color-border-subtle);">
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Project</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden md:table-cell">Category</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden xl:table-cell">Stack</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 hidden sm:table-cell">Order</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="divide-color: var(--color-border-subtle);">
                        @foreach($projects as $project)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                {{-- Thumbnail + Title --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-14 h-10 rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0 border"
                                            style="background: rgba(37,99,235,0.08); border-color: var(--color-border-subtle);">
                                            @if($project->thumbnail_url)
                                                <img src="{{ $project->thumbnail_url }}"
                                                    alt="{{ $project->title }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="font-semibold text-white text-sm truncate max-w-[220px]">{{ $project->title }}</p>
                                                @if($project->featured)
                                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold"
                                                        style="background: rgba(139,92,246,0.16); color: #A78BFA; border: 1px solid rgba(139,92,246,0.3);">
                                                        Featured
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-500 font-mono truncate max-w-[220px] mt-0.5">/{{ $project->slug }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Category --}}
                                <td class="px-5 py-4 hidden md:table-cell">
                                    <span class="text-xs text-slate-300">{{ $project->category }}</span>
                                </td>

                                {{-- Technologies --}}
                                <td class="px-5 py-4 hidden xl:table-cell">
                                    <div class="flex flex-wrap gap-1 max-w-[220px]">
                                        @foreach(array_slice($project->technologies ?? [], 0, 3) as $tech)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono text-slate-300 border"
                                                style="background: var(--color-bg-base); border-color: var(--color-border-subtle);">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                        @if(count($project->technologies ?? []) > 3)
                                            <span class="text-[10px] text-slate-500">+{{ count($project->technologies) - 3 }}</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-4">
                                    @if($project->status === 'published')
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

                                {{-- Sort Order --}}
                                <td class="px-5 py-4 hidden sm:table-cell">
                                    <span class="text-xs font-mono text-slate-400">{{ $project->sort_order }}</span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($project->isPublished())
                                            <a href="{{ route('projects.show', $project) }}"
                                                target="_blank"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 transition-colors"
                                                title="View on public site">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                                </svg>
                                            </a>
                                        @endif

                                        <a href="{{ route('admin.projects.edit', $project) }}"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-amber-400 hover:bg-amber-500/10 transition-colors"
                                            title="Edit project">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                        </a>

                                        <button type="button"
                                            onclick="confirmDelete('{{ $project->id }}', '{{ addslashes($project->title) }}')"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors"
                                            title="Delete project">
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

            @if($projects->hasPages())
                <div class="px-5 py-4 border-t" style="border-color: var(--color-border-subtle);">
                    {{ $projects->links() }}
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
                <h3 class="font-bold text-white text-sm">Delete Project</h3>
                <p class="text-xs text-slate-400 mt-1">
                    Are you sure you want to delete
                    <strong id="delete-project-name" class="text-white"></strong>?
                    This will permanently remove the project, thumbnail, and all gallery images.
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
    document.getElementById('delete-project-name').textContent = name;
    document.getElementById('delete-form').action = `/admin/projects/${id}`;
    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});
</script>
@endpush
