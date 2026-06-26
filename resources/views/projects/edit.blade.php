@extends('layouts.app')

@section('title', 'Edit Project: ' . $project->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <nav class="text-sm font-medium text-gray-500">
        <a href="{{ route('projects.index') }}" class="hover:text-gray-700 transition-colors">&larr; Cancel modification</a>
    </nav>

    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
        <div class="border-b border-gray-100 pb-4 mb-6">
            <h1 class="text-xl font-bold text-gray-900">Modify Project Workspace</h1>
            <p class="text-xs text-gray-500 mt-1">Update scope guidelines, core timeline deadlines, or tracking identifiers.</p>
        </div>

        <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT') <div>
                <label for="name" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Project Name <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}" required 
                       class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 ring-1 ring-red-500 @enderror">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</label>
                <textarea id="description" name="description" rows="4" 
                          class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500"
                          >{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Kickoff Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}"
                           class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="deadline" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Target Final Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('Y-m-d') : '') }}"
                           class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('projects.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 hover:bg-gray-100 rounded-md transition-colors">
                    Discard Changes
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                    💾 Save Updates
                </button>
            </div>
        </form>
    </div>
</div>
@endsection