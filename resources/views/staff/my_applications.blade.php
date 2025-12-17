@extends('layouts.app')

@section('page-heading', 'My Job Applications')

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div class="mb-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 sm:py-6 border-b border-gray-200">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">My Job Applications</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Showing <span class="font-medium">{{ $applications->firstItem() ?? 0 }}</span>-<span class="font-medium">{{ $applications->lastItem() ?? 0 }}</span> of <span class="font-medium">{{ $applications->total() }}</span> applications
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Job Title</th>
                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Location</th>
                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Status</th>
                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Applied Date</th>
                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($applications as $application)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                                <div class="font-medium text-gray-900">{{ $application->job->title ?? 'Job Deleted' }}</div>
                                @if($application->job)
                                    <div class="text-gray-500 text-xs mt-1">{{ $application->job->type ?? '—' }}</div>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">
                                {{ $application->job->location ?? '—' }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                                @php
                                    $statusMap = [
                                        'new' => ['class' => 'bg-blue-100 text-blue-800', 'label' => 'New'],
                                        'in_review' => ['class' => 'bg-yellow-100 text-yellow-800', 'label' => 'In Review'],
                                        'shortlisted' => ['class' => 'bg-purple-100 text-purple-800', 'label' => 'Shortlisted'],
                                        'rejected' => ['class' => 'bg-red-100 text-red-800', 'label' => 'Rejected'],
                                        'hired' => ['class' => 'bg-green-100 text-green-800', 'label' => 'Hired'],
                                    ];
                                    $status = $application->status ?? 'new';
                                    $statusInfo = $statusMap[$status] ?? ['class' => 'bg-gray-100 text-gray-800', 'label' => ucfirst($status)];
                                @endphp
                                <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold {{ $statusInfo['class'] }}">
                                    {{ $statusInfo['label'] }}
                                </span>
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">
                                {{ $application->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                                @if($application->job)
                                    <a href="{{ route('view_job', $application->job->id) }}" 
                                       class="text-blue-600 hover:text-blue-700 hover:underline">
                                        View Job
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 sm:px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-gray-500 text-sm font-medium">No applications found</p>
                                    <p class="text-gray-400 text-xs mt-1">Start applying to jobs to see them here</p>
                                    <a href="{{ route('all_jobs') }}" class="mt-4 text-blue-600 hover:text-blue-700 text-sm font-medium">
                                        Browse Jobs →
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
        <div class="px-4 sm:px-6 py-4 sm:py-5 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-sm text-gray-600 order-2 sm:order-1">
                    Showing <span class="font-medium">{{ $applications->firstItem() }}</span> to <span class="font-medium">{{ $applications->lastItem() }}</span> of <span class="font-medium">{{ $applications->total() }}</span> results
                </div>
                <div class="pagination order-1 sm:order-2">
                    {{ $applications->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

