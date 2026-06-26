@extends('layouts.app')

@section('title', $project->name . ' - Workspace')

@section('content')
<div class="space-y-6">
    <nav class="flex text-sm font-medium text-gray-500">
        <a href="{{ route('projects.index') }}" class="hover:text-gray-700 transition-colors">&larr; Back to Dashboard</a>
    </nav>

    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $project->name }}</h1>
                <p class="text-sm text-gray-500 mt-2 max-w-3xl leading-relaxed">
                    {{ $project->description ?? 'No project description provided.' }}
                </p>
            </div>
            
            <div class="flex flex-row md:flex-col gap-4 border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-6 shrink-0 text-xs">
                <div>
                    <span class="block text-gray-400 font-medium uppercase tracking-wider">Start Date</span>
                    <span class="block font-semibold text-gray-700 mt-0.5">
                        {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M d, Y') : 'Not Set' }}
                    </span>
                </div>
                <div>
                    <span class="block text-gray-400 font-medium uppercase tracking-wider">Deadline</span>
                    <span class="block font-semibold text-gray-700 mt-0.5">
                        {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('M d, Y') : 'Not Set' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Project Issues</h2>
                <p class="text-xs text-gray-500 mt-0.5">Track bugs, features, and chores allocated to this workspace.</p>
            </div>
            <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors">
                ➕ Log New Issue
            </a>
        </div>

        @if($project->issues->isEmpty())
            <div class="text-center bg-white border border-gray-200 border-dashed rounded-xl p-8">
                <p class="text-sm text-gray-500">No issues have been logged to this project yet. Looking clear!</p>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-xs divide-y divide-gray-100">
                @foreach($project->issues as $issue)
                    <div class="p-4 hover:bg-gray-50 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('issues.show', $issue) }}" class="text-base font-semibold text-gray-900 hover:text-indigo-600 transition-colors">
                                    {{ $issue->title }}
                                </a>
                                
                                @if($issue->status === 'open')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Open</span>
                                @elseif($issue->status === 'in_progress')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">In Progress</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">Closed</span>
                                @endif

                                @if($issue->priority === 'high')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">High</span>
                                @elseif($issue->priority === 'medium')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-orange-50 text-orange-700 border border-orange-100">Medium</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-200">Low</span>
                                @endif
                            </div>
                            
                            <p class="text-xs text-gray-600 line-clamp-1">
                                {{ $issue->description ?? 'No context details provided.' }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6 shrink-0 text-xs">
                            <span class="text-gray-400">
                                Due: <strong class="text-gray-700 font-medium">{{ $issue->due_date ? \Carbon\Carbon::parse($issue->due_date)->format('M d, Y') : 'None' }}</strong>
                            </span>
                            <a href="{{ route('issues.show', $issue) }}" class="font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                                Details &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection