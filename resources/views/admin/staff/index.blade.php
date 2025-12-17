@extends('layouts.app')
@section('page-heading', 'Staff Members')
@section('content')
<style>
    /* Pagination Styling - Works with Laravel's default pagination */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .pagination > li {
        display: inline-block;
    }
    
    .pagination > li > a,
    .pagination > li > span {
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        border: 1px solid #e5e7eb;
        background: white;
        color: #666;
    }
    
    .pagination > li > a:hover {
        background: #f0f4ff;
        color: #1e40af;
        border-color: #1e40af;
    }
    
    .pagination > .active > span,
    .pagination > .active > a {
        background: #1e40af;
        color: white;
        border-color: #1e40af;
        cursor: default;
    }
    
    .pagination > .disabled > span,
    .pagination > .disabled > a {
        background: #f1f5f9;
        color: #aaa;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    /* Responsive Pagination */
    @media (max-width: 768px) {
        .pagination {
            gap: 6px;
        }
        
        .pagination > li > a,
        .pagination > li > span {
            padding: 8px 12px;
            font-size: 13px;
            min-width: 36px;
        }
    }
    
    @media (max-width: 480px) {
        .pagination {
            gap: 5px;
        }
        
        .pagination > li > a,
        .pagination > li > span {
            padding: 7px 10px;
            font-size: 12px;
            min-width: 32px;
        }
    }
</style>
@if (session('success'))
    <div class="mb-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
    {{-- Header Section Inside Card --}}
    <div class="px-4 sm:px-6 py-4 sm:py-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-0">
        <div class="flex-1 min-w-0">
            <p class="text-xs sm:text-sm text-gray-500 mb-1">MANAGE</p>
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Staff Members</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Showing <span class="font-medium">{{ $staff->firstItem() ?? 0 }}</span>-<span class="font-medium">{{ $staff->lastItem() ?? 0 }}</span> of <span class="font-medium">{{ $staff->total() }}</span> staff members
            </p>
        </div>
        <a href="{{ route('admin.staff.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg shadow-sm transition text-sm sm:text-base whitespace-nowrap">
            + Add New
        </a>
    </div>

    {{-- FILTERS --}}
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-200 bg-gray-50">
        <form method="GET" class="space-y-3 sm:space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                {{-- Search Filter --}}
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Name or Email..." 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Status Filter --}}
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Date From --}}
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">From Date</label>
                    <input type="date" name="from" value="{{ request('from') }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Date To --}}
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">To Date</label>
                    <input type="date" name="to" value="{{ request('to') }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition w-full sm:w-auto">
                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Apply Filters
                </button>
                <a href="{{ route('admin.staff.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs sm:text-sm font-medium rounded-lg transition w-full sm:w-auto">
                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="table-responsive overflow-x-auto">
    <table class="w-full text-left" id="search_table">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Staff ID</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Name</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Email</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Job Role</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Status</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach ($staff as $member)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-900 font-medium break-words">
                        {{ $member->staff_id ?? '—' }}
                    </td>
                    <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-900 font-medium break-words">{{ $member->name }}</td>
                    <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600 break-words">
                        <a href="mailto:{{ $member->email }}" class="hover:text-blue-600 hover:underline">{{ $member->email }}</a>
                    </td>
                    <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600 break-words">
                        {{ $member->job_role ?? '—' }}
                    </td>
                    <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                        @php
                            $badgeClass = match($member->status) {
                                'Active'  => 'bg-green-100 text-green-800',
                                'Inactive'  => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">{{ $member->status ?? 'N/A' }}</span>
                    </td>
                    <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                        <div class="flex gap-1 sm:gap-2">
                            <a href="{{ route('admin.staff.edit', $member->id) }}"
                               class="p-1.5 sm:px-3 sm:py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs sm:text-sm transition"
                               title="Edit">
                               <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                               </svg>
                            </a>
                            <button onclick="openModal({{ $member->id }})"
                                    class="p-1.5 sm:px-3 sm:py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-xs sm:text-sm transition"
                                    title="Delete">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
            @if($staff->count() == 0)
                <tr>
                    <td colspan="6" class="px-3 sm:px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <p class="text-gray-500 text-sm font-medium">No staff members found</p>
                            @if(request('search') || request('status') || request('from') || request('to'))
                                <p class="text-gray-400 text-xs mt-1">Try clearing your filters</p>
                            @endif
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
    </div>
    
    {{-- Pagination --}}
    @if($staff->hasPages())
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-t border-gray-200">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600 order-2 sm:order-1">
                Showing <span class="font-medium">{{ $staff->firstItem() }}</span> to <span class="font-medium">{{ $staff->lastItem() }}</span> of <span class="font-medium">{{ $staff->total() }}</span> results
            </div>
            <div class="pagination order-1 sm:order-2">
                {{ $staff->appends(request()->except('page'))->links() }}
            </div>
        </div>
    </div>
    @endif
                
</div>

{{-- DELETE MODAL --}}
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white p-4 sm:p-6 rounded-lg w-full max-w-sm text-center shadow-lg">
        <h2 class="text-lg sm:text-xl font-semibold mb-2 text-gray-900">Delete Staff Member?</h2>
        <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6">Are you sure you want to delete this staff member?</p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex flex-col sm:flex-row justify-center gap-2 sm:gap-3">
                <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 rounded text-xs sm:text-sm transition w-full sm:w-auto">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-xs sm:text-sm transition w-full sm:w-auto">
                    Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Get base URL from Laravel (handles subdirectory automatically)
const baseUrl = "{{ url('/') }}";

function openModal(id) {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteForm').action = baseUrl + '/admin/staff/delete/' + id;
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

@endsection
