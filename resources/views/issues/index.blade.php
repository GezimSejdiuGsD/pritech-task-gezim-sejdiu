@extends('layouts.app')

@section('title', 'Global Issues Feed - Mini Issue Tracker')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Global Issues Feed</h1>
        <p class="text-sm text-gray-500 mt-1">Monitor, filter, and audit tasks across all active team workspaces.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-xs">
        <form action="{{ route('issues.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            
            <div class="col-span-1 sm:col-span-4 border-b border-gray-100 pb-3 mb-2">
                <label for="search-input" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Live Search Tickets</label>
                <input type="text" id="search-input" placeholder="Type keywords to look up title or context summaries..." 
                       class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 bg-white">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</label>
                <select id="status" name="status" class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div>
                <label for="priority" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Priority</label>
                <select id="priority" name="priority" class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Priorities</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>

            <div>
                <label for="tag_id" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Tag</label>
                <select id="tag_id" name="tag_id" class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Tags</option>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full justify-center inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                    🔍 Filter
                </button>
                @if(request()->hasAny(['status', 'priority', 'tag_id']))
                    <a href="{{ route('issues.index') }}" class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors" title="Clear Filters">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if($issues->isEmpty())
        <div class="text-center bg-white border border-gray-200 rounded-xl p-12 shadow-xs">
            <div class="text-4xl">🌤️</div>
            <h3 class="mt-4 text-sm font-semibold text-gray-900">No issues match the criteria</h3>
            <p class="mt-1 text-sm text-gray-500">Try adjusting your active filter parameters or view all tracking tickets.</p>
        </div>
    @else
        <div class="bg-white border border-gray-200 rounded-xl shadow-xs overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs text-gray-400 font-medium uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Issue Detail</th>
                        <th class="px-6 py-3 hidden md:table-cell">Project Workspace</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-center">Priority</th>
                        <th class="px-6 py-3 hidden sm:table-cell">Assigned Tags</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody id="issues-table-body" class="divide-y divide-gray-200 bg-white">
                    @foreach($issues as $issue)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 max-w-xs sm:max-w-md">
                                <div class="font-semibold text-gray-900 truncate">
                                    <a href="{{ route('issues.show', $issue) }}" class="hover:text-indigo-600 transition-colors">
                                        {{ $issue->title }}
                                    </a>
                                </div>
                                <div class="text-xs text-gray-400 truncate mt-0.5">
                                    Due: {{ $issue->due_date ? \Carbon\Carbon::parse($issue->due_date)->format('M d, Y') : 'None Assigned' }}
                                </div>
                            </td>
                            
                            <td class="px-6 py-4 hidden md:table-cell truncate max-w-xs font-medium text-gray-500">
                                <a href="{{ route('projects.show', $issue->project) }}" class="hover:underline hover:text-gray-900">
                                    {{ $issue->project->name }}
                                </a>
                            </td>

                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                    {{ $issue->status === 'open' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                                    {{ $issue->status === 'in_progress' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                                    {{ $issue->status === 'closed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $issue->status)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                    {{ $issue->priority === 'high' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}
                                    {{ $issue->priority === 'medium' ? 'bg-orange-50 text-orange-700 border border-orange-100' : '' }}
                                    {{ $issue->priority === 'low' ? 'bg-gray-100 text-gray-700 border border-gray-200' : '' }}">
                                    {{ ucfirst($issue->priority) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 hidden sm:table-cell max-w-xs">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($issue->tags as $tag)
                                        <span class="px-1.5 py-0.5 rounded-md text-xxs font-medium border border-gray-100" style="background-color: {{ $tag->color ?? '#F3F4F6' }}; color: #1F2937;">
                                            {{ $tag->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">-</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap text-xs font-semibold">
                                <a href="{{ route('issues.show', $issue) }}" class="text-indigo-600 hover:text-indigo-900 transition-colors">
                                    Manage &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    let debounceTimer;

    document.getElementById('search-input').addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value;

        // Delay executing request by 300ms to wait until user pauses typing
        debounceTimer = setTimeout(() => {
            executeSearch(query);
        }, 300);
    });

    async function executeSearch(searchString) {
        const tableBody = document.getElementById('issues-table-body');
        
        // Pull extra active filter parameters dynamically to preserve compound sorting state
        const status = document.getElementById('status').value;
        const priority = document.getElementById('priority').value;
        const tagId = document.getElementById('tag_id').value;

        const url = `/issues?search=${encodeURIComponent(searchString)}&status=${status}&priority=${priority}&tag_id=${tagId}`;
        
        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();

            tableBody.innerHTML = '';

            if (data.issues.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400 italic">No issues match those matching keywords.</td></tr>`;
                return;
            }

            data.issues.forEach(issue => {
                const statusLabel = issue.status.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase());
                const priorityLabel = issue.priority.charAt(0).toUpperCase() + issue.priority.slice(1);
                
                let statusClasses = '';
                if (issue.status === 'open') statusClasses = 'bg-blue-50 text-blue-700 border border-blue-100';
                else if (issue.status === 'in_progress') statusClasses = 'bg-amber-50 text-amber-700 border border-amber-100';
                else if (issue.status === 'closed') statusClasses = 'bg-emerald-50 text-emerald-700 border border-emerald-100';

                let priorityClasses = '';
                if (issue.priority === 'high') priorityClasses = 'bg-red-50 text-red-700 border border-red-100';
                else if (issue.priority === 'medium') priorityClasses = 'bg-orange-50 text-orange-700 border border-orange-100';
                else if (issue.priority === 'low') priorityClasses = 'bg-gray-100 text-gray-700 border border-gray-200';

                let tagsHTML = '';
                if (issue.tags && issue.tags.length > 0) {
                    issue.tags.forEach(tag => {
                        tagsHTML += `<span class="px-1.5 py-0.5 rounded-md text-xxs font-medium border border-gray-100" style="background-color: ${tag.color || '#F3F4F6'}; color: #1F2937;">${tag.name}</span> `;
                    });
                } else {
                    tagsHTML = '<span class="text-xs text-gray-400 italic">-</span>';
                }

                const row = `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 max-w-xs sm:max-w-md">
                            <div class="font-semibold text-gray-900 truncate">
                                <a href="/issues/${issue.id}" class="hover:text-indigo-600 transition-colors">${issue.title}</a>
                            </div>
                            <div class="text-xs text-gray-400 truncate mt-0.5">
                                Due: ${issue.due_date ? new Date(issue.due_date).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : 'None Assigned'}
                            </div>
                        </td>
                        <td class="px-6 py-4 hidden md:table-cell truncate max-w-xs font-medium text-gray-500">
                            <a href="/projects/${issue.project_id}" class="hover:underline hover:text-gray-900">${issue.project ? issue.project.name : '-'}</a>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold ${statusClasses}">
                                ${statusLabel}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold ${priorityClasses}">
                                ${priorityLabel}
                            </span>
                        </td>
                        <td class="px-6 py-4 hidden sm:table-cell max-w-xs">
                            <div class="flex flex-wrap gap-1">${tagsHTML}</div>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap text-xs font-semibold">
                            <a href="/issues/${issue.id}" class="text-indigo-600 hover:text-indigo-900 transition-colors">Manage &rarr;</a>
                        </td>
                    </tr>
                `;
                tableBody.insertAdjacentHTML('beforeend', row);
            });
        } catch (err) {
            console.error("Live search request failed:", err);
        }
    }
</script>
@endpush