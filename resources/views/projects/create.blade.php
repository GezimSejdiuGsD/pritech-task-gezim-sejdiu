@extends('layouts.app')

@section('title', 'Create New Project - Mini Issue Tracker')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <nav class="text-sm font-medium text-gray-500">
        <a href="{{ route('projects.index') }}" class="hover:text-gray-700 transition-colors">&larr; Cancel and go back</a>
    </nav>

    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
        <div class="border-b border-gray-100 pb-4 mb-6">
            <h1 class="text-xl font-bold text-gray-900">Initialize New Project</h1>
            <p class="text-xs text-gray-500 mt-1">Set up a unique collaborative workspace area for tracking nested engineering issues.</p>
        </div>

        <form action="{{ route('projects.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
            <div>
                <label for="name" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Project Name <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required 
                       class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 ring-1 ring-red-500 @enderror"
                       placeholder="e.g., Mobile App Core Architecture">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</label>
                <textarea id="description" name="description" rows="4" 
                          class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500"
                          placeholder="Provide a comprehensive summary detailing scope parameters or team roles..."></textarea>{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Kickoff Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                           class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="deadline" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider">Target Final Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}"
                           class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('projects.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 hover:bg-gray-100 rounded-md transition-colors">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                    🚀 Create Project Workspace
                </button>
            </div>
        </form>
    </div>
</div>
@endsection