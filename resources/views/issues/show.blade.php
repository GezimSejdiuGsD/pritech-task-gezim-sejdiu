@extends('layouts.app')

@section('title', 'Issue #' . $issue->id . ': ' . $issue->title)

@section('content')
<div class="space-y-6" data-issue-id="{{ $issue->id }}">
    <nav class="text-sm font-medium text-gray-500">
        <a href="{{ route('projects.show', $issue->project) }}" class="hover:text-gray-700 transition-colors">&larr; Back to {{ $issue->project->name }} Workspace</a>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-gray-400">Issue #{{ $issue->id }}</span>
                    
                    <span id="status-badge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold 
                        {{ $issue->status === 'open' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                        {{ $issue->status === 'in_progress' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                        {{ $issue->status === 'closed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}">
                        {{ ucwords(str_replace('_', ' ', $issue->status)) }}
                    </span>

                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold
                        {{ $issue->priority === 'high' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}
                        {{ $issue->priority === 'medium' ? 'bg-orange-50 text-orange-700 border border-orange-100' : '' }}
                        {{ $issue->priority === 'low' ? 'bg-gray-100 text-gray-700 border border-gray-200' : '' }}">
                        {{ ucfirst($issue->priority) }} Priority
                    </span>
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mt-3">{{ $issue->title }}</h1>
                
                <div class="text-sm text-gray-700 mt-4 border-t border-gray-100 pt-4 leading-relaxed whitespace-pre-line">
                    {{ $issue->description ?? 'No detailed description provided for this issue.' }}
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs space-y-6">
                <h3 class="text-lg font-bold text-gray-900">Discussion Threads</h3>

                <form id="comment-form" class="space-y-4 bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <div id="comment-errors" class="hidden p-3 text-xs text-red-800 bg-red-50 border border-red-200 rounded-md"></div>

                    <div>
                        <label for="author_name" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Your Name</label>
                        <input type="text" id="author_name" name="author_name" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-hidden focus:ring-2 focus:ring-indigo-500 bg-white text-sm">
                    </div>
                    <div>
                        <label for="body" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Comment Message</label>
                        <textarea id="body" name="body" rows="3" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-hidden focus:ring-2 focus:ring-indigo-500 bg-white text-sm" placeholder="Write an insightful response..."></textarea>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                        💬 Post Comment
                    </button>
                </form>

                <div id="comments-wrapper" class="space-y-4 divide-y divide-gray-100">
                </div>

                <div id="comments-pagination" class="flex justify-between items-center pt-4 text-xs">
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-2">Meta Details</h3>
                
                <div class="text-xs space-y-3">
                    <div>
                        <span class="block text-gray-400 font-medium">Workspace Project</span>
                        <a href="{{ route('projects.show', $issue->project) }}" class="font-semibold text-indigo-600 hover:underline mt-0.5 block text-sm">
                            {{ $issue->project->name }}
                        </a>
                    </div>
                    <div>
                        <span class="block text-gray-400 font-medium">Target Due Date</span>
                        <span class="font-medium text-gray-800 mt-0.5 block text-sm">
                            {{ $issue->due_date ? \Carbon\Carbon::parse($issue->due_date)->format('M d, Y') : 'No target date assigned' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Issue Tags</h3>
                    <button onclick="toggleTagManagerForm()" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900 cursor-pointer">
                        ⚙️ Manage
                    </button>
                </div>

                <div id="active-tags-list" class="flex flex-wrap gap-1.5">
                    @forelse($issue->tags as $tag)
                        <span data-tag-id="{{ $tag->id }}" class="px-2 py-0.5 rounded-md text-xs font-medium border border-gray-200 shadow-xs" style="background-color: {{ $tag->color ?? '#E5E7EB' }}; color: #111827;">
                            {{ $tag->name }}
                        </span>
                    @empty
                        <p id="no-tags-fallback" class="text-xs text-gray-400 italic">No tags attached to this issue.</p>
                    @endforelse
                </div>

                <div id="inline-tag-manager" class="hidden bg-gray-50 p-3 rounded-lg border border-gray-200 space-y-2 mt-2">
                    <p class="text-xs font-semibold text-gray-600">Select tags to attach/detach:</p>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        @foreach($allTags as $tag)
                            <label class="flex items-center space-x-2 bg-white p-2 border border-gray-200 rounded-sm cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" 
                                       class="tag-toggle-checkbox text-indigo-600 focus:ring-indigo-500 rounded-sm"
                                       value="{{ $tag->id }}"
                                       {{ $issue->tags->contains($tag->id) ? 'checked' : '' }}>
                                <span class="truncate">{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-2">
                    Assigned Members
                </h3>
                
                <div id="assigned-members-list" class="flex flex-wrap gap-2">
                    @forelse($issue->users as $user)
                        <div data-user-badge="{{ $user->id }}" class="flex items-center space-x-1.5 text-xs text-gray-700 bg-gray-50 px-2.5 py-1 border border-gray-200 rounded-full shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span class="font-medium">{{ $user->name }}</span>
                        </div>
                    @empty
                        <p id="no-members-fallback" class="text-xs text-gray-400 italic">No team members assigned yet.</p>
                    @endforelse
                </div>

                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 space-y-2 mt-3">
                    <p class="text-xs font-semibold text-gray-600">Assign / Revoke Access:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs max-h-40 overflow-y-auto pr-1">
                        @foreach(\App\Models\User::all() as $user)
                            <label class="flex items-center space-x-2 bg-white p-2 border border-gray-200 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                <input type="checkbox" 
                                    class="member-toggle-checkbox text-indigo-600 focus:ring-indigo-500 rounded-sm"
                                    value="{{ $user->id }}"
                                    {{ $issue->users->contains($user->id) ? 'checked' : '' }}>
                                <span class="truncate font-medium text-gray-700">{{ $user->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const issueId = document.querySelector('[data-issue-id]').getAttribute('data-issue-id');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function apiRequest(url, method = 'GET', body = null) {
        const config = {
            method: method,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        };
        if (body) config.body = JSON.stringify(body);
        const response = await fetch(url, config);
        return response;
    }

    function toggleTagManagerForm() {
        document.getElementById('inline-tag-manager').classList.toggle('hidden');
    }

    document.querySelectorAll('.tag-toggle-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', async function() {
            const tagId = this.value;
            const url = `/issues/${issueId}/tags/toggle`;

            try {
                const response = await apiRequest(url, 'POST', { tag_id: tagId });
                const data = await response.json();

                if (data.success) {
                    const activeTagsContainer = document.getElementById('active-tags-list');
                    activeTagsContainer.innerHTML = ''; 

                    if (data.current_tags.length === 0) {
                        activeTagsContainer.innerHTML = '<p id="no-tags-fallback" class="text-xs text-gray-400 italic">No tags attached to this issue.</p>';
                    } else {
                        data.current_tags.forEach(tag => {
                            const badge = document.createElement('span');
                            badge.className = 'px-2 py-0.5 rounded-md text-xs font-medium border border-gray-200 shadow-xs';
                            badge.style.backgroundColor = tag.color || '#E5E7EB';
                            badge.style.color = '#111827';
                            badge.textContent = tag.name;
                            activeTagsContainer.appendChild(badge);
                        });
                    }
                }
            } catch (err) {
                console.error("Tag sync failure:", err);
            }
        });
    });

    // Multiple User Assignment Checkbox Handling
    document.querySelectorAll('.member-toggle-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', async function() {
            const userId = this.value;
            const url = `/issues/${issueId}/users/toggle`;

            try {
                const response = await apiRequest(url, 'POST', { user_id: userId });
                const data = await response.json();

                if (data.success) {
                    const container = document.getElementById('assigned-members-list');
                    container.innerHTML = '';

                    if (data.current_users.length === 0) {
                        container.innerHTML = '<p id="no-members-fallback" class="text-xs text-gray-400 italic">No team members assigned yet.</p>';
                    } else {
                        data.current_users.forEach(user => {
                            container.insertAdjacentHTML('beforeend', `
                                <div data-user-badge="${user.id}" class="flex items-center space-x-1.5 text-xs text-gray-700 bg-gray-50 px-2.5 py-1 border border-gray-200 rounded-full shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="font-medium">${user.name}</span>
                                </div>
                            `);
                        });
                    }
                }
            } catch (err) {
                console.error("User assignment adjustment sync failure:", err);
            }
        });
    });

    async function fetchComments(page = 1) {
        const response = await apiRequest(`/issues/${issueId}/comments?page=${page}`);
        const data = await response.json();
        
        renderComments(data.data);
        renderPagination(data);
    }

    function renderComments(comments) {
        const container = document.getElementById('comments-wrapper');
        container.innerHTML = '';

        if (comments.length === 0) {
            container.innerHTML = '<p class="text-xs text-gray-400 text-center py-4">No discussions recorded yet. Start the conversation below!</p>';
            return;
        }

        comments.forEach(comment => {
            const formattedDate = new Date(comment.created_at).toLocaleDateString('en-US', {
                month: 'short', day: 'numeric', year: 'numeric'
            });
            
            const commentBlock = `
                <div class="pt-4 first:pt-0 flex flex-col gap-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-gray-800">${comment.author_name}</span>
                        <span class="text-gray-400">${formattedDate}</span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed mt-1">${comment.body}</p>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', commentBlock);
        });
    }

    function renderPagination(meta) {
        const container = document.getElementById('comments-pagination');
        container.innerHTML = '';

        if (meta.last_page <= 1) return;

        const prevButton = `<button onclick="fetchComments(${meta.current_page - 1})" ${meta.current_page === 1 ? 'disabled class="text-gray-300 cursor-not-allowed"' : 'class="text-indigo-600 font-semibold hover:underline cursor-pointer"'}>&larr; Older</button>`;
        const statusSpan = `<span class="text-gray-500 font-medium">Page ${meta.current_page} of ${meta.last_page}</span>`;
        const nextButton = `<button onclick="fetchComments(${meta.current_page + 1})" ${meta.current_page === meta.last_page ? 'disabled class="text-gray-300 cursor-not-allowed"' : 'class="text-indigo-600 font-semibold hover:underline cursor-pointer"'}>Newer &rarr;</button>`;

        container.innerHTML = prevButton + statusSpan + nextButton;
    }

    // Form Submission Handling
    document.getElementById('comment-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const errorDiv = document.getElementById('comment-errors');
        errorDiv.classList.add('hidden');

        const formData = {
            author_name: document.getElementById('author_name').value,
            body: document.getElementById('body').value
        };

        try {
            const response = await apiRequest(`/issues/${issueId}/comments`, 'POST', formData);
            const data = await response.json();

            if (response.status === 201 && data.success) {
                document.getElementById('body').value = '';
                
                fetchComments(1); 
            } else if (response.status === 422) {
                errorDiv.innerHTML = Object.values(data.errors).flat().join('<br>');
                errorDiv.classList.remove('hidden');
            }
        } catch (err) {
            console.error("Failed to post comment due to network or server error:", err);
        }
    });

    document.addEventListener('DOMContentLoaded', () => fetchComments(1));
</script>
@endpush