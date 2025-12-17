@extends('layouts.app')
@section('page-heading', 'Payslips Management')
@section('content')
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
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Payslips</h1>
        </div>
        <a href="{{ route('admin.payslips.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg shadow-sm transition text-sm sm:text-base whitespace-nowrap">
            + Add New
        </a>
    </div>

    {{-- FILTERS --}}
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-200 bg-gray-50">
        <form method="GET" class="space-y-3 sm:space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                {{-- Staff Filter --}}
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Staff Member</label>
                    <select name="staff_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Staff</option>
                        @foreach($staff ?? [] as $user)
                            <option value="{{ $user->id }}" {{ request('staff_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pay Period Filter --}}
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Pay Period</label>
                    <input type="text" name="pay_period" value="{{ request('pay_period') }}" 
                           placeholder="e.g., December 2025" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                <a href="{{ route('admin.payslips.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs sm:text-sm font-medium rounded-lg transition w-full sm:w-auto">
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
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Staff</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Pay Period</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">PDF</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Uploaded</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($payslips as $payslip)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-900 font-medium break-words">{{ $payslip->staff->name }}</td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">{{ $payslip->pay_period }}</td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                    <a href="{{ asset('payslips/'.$payslip->file_path) }}" target="_blank"
                       class="text-blue-600 hover:underline text-xs sm:text-sm">
                       View PDF
                    </a>
                </td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">{{ $payslip->created_at->format('d M, Y') }}</td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                    <div class="flex gap-1 sm:gap-2">
                        <a href="{{ route('admin.payslips.edit', $payslip->id) }}"
                           class="p-1.5 sm:px-3 sm:py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs sm:text-sm transition"
                           title="Edit">
                           <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                               <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                           </svg>
                        </a>
                        <button onclick="openDeleteModal({{ $payslip->id }})"
                                class="p-1.5 sm:px-3 sm:py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-xs sm:text-sm transition"
                                title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 sm:px-6 py-4 text-center text-xs sm:text-sm text-gray-500">No payslips available.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
        {{-- Pagination --}}
    @if($payslips->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
            {{ $payslips->links() }}
        </div>
    @endif
</div>


<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg w-full max-w-sm text-center">
        <h2 class="text-lg sm:text-xl font-semibold mb-2 text-gray-900">Delete Payslip?</h2>
        <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6">Are you sure you want to delete this payslip?</p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex flex-col sm:flex-row justify-center gap-2 sm:gap-3">
                <button type="button"
                        onclick="closeDeleteModal()"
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
    
    function openDeleteModal(id) {
        document.getElementById("deleteModal").classList.remove("hidden");
        document.getElementById("deleteForm").action = baseUrl + "/admin/payslips/delete/" + id;
    }

    function closeDeleteModal() {
        document.getElementById("deleteModal").classList.add("hidden");
    }
</script>
@endsection
