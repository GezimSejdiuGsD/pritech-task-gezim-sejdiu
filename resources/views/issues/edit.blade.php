@extends('layouts.app')

@section('title', 'Modify Issue #' . $issue->id)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <nav class="text-sm font-medium text-gray-500">
        <a href="{{ route('issues.show', $issue) }}" class="hover:text-gray-700 transition-colors">&larr; Cancel and return to issue detail page</a>
    </nav>

    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
        <div class="border-b border-gray-100 pb-4 mb-6">
            <h1 class="text-xl font-bold text-gray-900">Modify Tracking Ticket Parameters</h1>
            <p class="text-xs text-gray-500 mt-1">Reassign scope mapping, escalate tracking status levels, or shift targeted dates.</p>
        </div>

        <form action="{{ route('issues.update', $issue) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT') <div>
                <label for="project_id" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Project Workspace Workspace <span class="text-red-500">*</span></label>
                <select id="project_id" name="project_id" required 
                        class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" 
                            {{ old('project_id', $issue->project_id) == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Issue Title <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $issue->title) }}" required 
                       class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 @error('title') border-red-500 @enderror">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Detailed Context & Steps to Reproduce</label>
                <textarea id="description" name="description" rows="5" 
                          class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500"
                          >{{ old('description', $issue->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="status" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Status Level</label>
                    <select id="status" name="status" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                        <option value="open" {{ old('status', $issue->status) === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ old('status', $issue->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="closed" {{ old('status', $issue->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Priority Urgency</label>
                    <select id="priority" name="priority" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                        <option value="low" {{ old('priority', $issue->priority) === 'low' ? 'selected' : '' }}>Low Level</option>
                        <option value="medium" {{ old('priority', $issue->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $issue->priority) === 'high' ? 'selected' : '' }}>High Urgency</option>
                    </select>
                </div>

                <div>
                    <label for="due_date" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Target Resolution Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $issue->due_date ? \Carbon\Carbon::parse($issue->due_date)->format('Y-m-d') : '') }}"
                           class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('issues.show', $issue) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 hover:bg-gray-100 rounded-md transition-colors">
                    Cancel Changes
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                    💾 Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection