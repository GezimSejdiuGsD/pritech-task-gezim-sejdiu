@extends('layouts.app')

@section('title', 'Projects Dashboard - Mini Issue Tracker')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Projects Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your team's projects, timelines, and open tasks.</p>
        </div>
        <div>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors">
                ✨ Create New Project
            </a>
        </div>
    </div>

    @if($projects->isEmpty())
        <div class="text-center bg-white border border-gray-200 rounded-xl p-12 shadow-xs">
            <div class="text-4xl">📁</div>
            <h3 class="mt-4 text-sm font-semibold text-gray-900">No projects found</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by creating your very first project tracking space.</p>
            <div class="mt-6">
                <a href="{{ route('projects.create') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                    Create project <span aria-hidden="true"> &rarr;</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="bg-white border border-gray-200 rounded-xl shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-start justify-between gap-4">
                            <h2 class="text-lg font-bold text-gray-900 truncate">
                                <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600 transition-colors">
                                    {{ $project->name }}
                                </a>
                            </h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $project->issues_count }} {{ Str::plural('Issue', $project->issues_count) }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 mt-3 line-clamp-3">
                            {{ $project->description ?? 'No description provided for this project.' }}
                        </p>

                        <div class="mt-6 pt-4 border-t border-gray-100 grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="block text-gray-400 font-medium uppercase tracking-wider">Start Date</span>
                                <span class="block font-medium text-gray-700 mt-0.5">
                                    {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M d, Y') : 'Not Set' }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-gray-400 font-medium uppercase tracking-wider">Deadline</span>
                                <span class="block font-medium text-gray-700 mt-0.5">
                                    {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('M d, Y') : 'Not Set' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 flex items-center justify-between">
                        <a href="{{ route('projects.show', $project) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            View Workspace &rarr;
                        </a>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('projects.edit', $project) }}" class="text-xs font-medium text-gray-500 hover:text-gray-900 transition-colors">
                                Edit
                            </a>
                            
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete this project and all of its nested issues?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700 transition-colors cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection