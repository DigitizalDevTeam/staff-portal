@extends('layouts.app')

@section('page-heading', 'My Certifications')
@section('content')
<div class="mx-auto p-6 space-y-6">

    <div class="rounded-2xl border border-gray-200 bg-white px-6 py-5 shadow-sm">
        <h2 class="text-2xl font-semibold text-gray-900">My Certifications</h2>
        <p class="text-sm text-gray-500">Monitor compliance status and keep documents up to date.</p>
    </div>

    <div class="grid grid-cols-1 gap-6">

        @forelse($certs as $cert)
        @php
            $badgeMap = [
                'valid' => ['class' => 'bg-emerald-100 text-emerald-700', 'label' => 'Valid'],
                'expired' => ['class' => 'bg-rose-100 text-rose-700', 'label' => 'Expired'],
                'expiring' => ['class' => 'bg-amber-100 text-amber-700', 'label' => 'Expiring Soon'],
                'warning' => ['class' => 'bg-amber-100 text-amber-700', 'label' => 'Expiring Soon'],
                'pending' => ['class' => 'bg-yellow-100 text-yellow-700', 'label' => 'Pending'],
                'rejected' => ['class' => 'bg-red-100 text-red-700', 'label' => 'Rejected'],
            ];
            $statusInfo = $badgeMap[$cert->status] ?? ['class' => 'bg-gray-100 text-gray-600', 'label' => ucfirst($cert->status)];
            $badgeClass = $statusInfo['class'];
            $statusLabel = $statusInfo['label'];
        @endphp
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-xl font-semibold text-gray-900">{{ $cert->name }}</h3>
                    <p class="text-sm text-gray-500">#{{ $cert->number }}</p>
                </div>
                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
                    <span class="h-2 w-2 rounded-full bg-current"></span>
                    {{ $statusLabel }}
                </span>
            </div>

            <dl class="mt-4 grid gap-4 text-sm text-gray-600 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="font-semibold text-gray-500 mb-1">Certification Name</dt>
                    <dd class="text-gray-900 font-medium">{{ $cert->name }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-gray-500 mb-1">Number / ID</dt>
                    <dd class="text-gray-900">{{ $cert->number ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-gray-500 mb-1">Issue Date</dt>
                    <dd class="text-gray-900">{{ $cert->issue_date ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-gray-500 mb-1">Expiry Date</dt>
                    <dd class="text-gray-900">{{ $cert->expiry_date ?? '—' }}</dd>
                </div>
            </dl>

            {{-- Only show approved document if it exists AND there's no pending document waiting for approval --}}
            @if($cert->document && !$cert->pending_document)
            <div class="mt-4 pt-4 border-t border-gray-200">
                <dt class="font-semibold text-gray-500 text-sm mb-2">Approved Document</dt>
                <dd>
                    <a href="{{ asset($cert->document) }}" target="_blank"
                       class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-700 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View approved file
                    </a>
                </dd>
            </div>
            @endif

            <div class="mt-6 rounded-2xl border border-gray-100 bg-gray-50 p-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Upload Updated Certificate Document</h4>
                <p class="text-xs text-gray-500 mb-3">Optionally upload updated certificate document (PDF/JPG) for admin review.</p>
                
                <form action="{{ route('staff.certifications.upload', $cert->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-sm font-semibold text-gray-700">Select File (PDF or JPG)</label>
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg"
                               class="block w-full rounded-lg border border-dashed border-gray-300 bg-white px-4 py-3 text-sm text-gray-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                        @error('document')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Upload for Review
                    </button>
                </form>

                @if($cert->pending_document)
                    <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                        <p class="text-sm font-semibold text-amber-700">⚠️ Pending admin approval…</p>
                        <p class="text-xs text-amber-600 mt-1">Your uploaded document is waiting for admin review. The previous approved document will be replaced once approved.</p>
                    </div>
                @elseif(!$cert->pending_document && $cert->status == 'rejected')
                    <p class="mt-3 text-sm font-semibold text-rose-600">Previous document was rejected. Please upload a new one.</p>
                @endif
            </div>

        </div>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-200 bg-white p-10 text-center text-sm text-gray-500">
                No certifications have been linked to your profile yet.
            </div>
        @endforelse

    </div>
</div>
@endsection
