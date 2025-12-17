

<?php $__env->startSection('page-heading', isset($job) ? 'Applications for: ' . $job->title : 'All Job Applications'); ?>

<?php $__env->startSection('content'); ?>

<div class="max-w-7xl mx-auto">

    <?php if(session('success')): ?>
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <?php if(isset($job)): ?>
                    <a href="<?php echo e(route('admin.jobs.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm mb-1 inline-flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Jobs
                    </a>
                    <h1 class="text-xl font-bold text-gray-900"><?php echo e($job->title); ?></h1>
                    <p class="text-sm text-gray-500"><?php echo e($applications->total()); ?> application(s)</p>
                <?php else: ?>
                    <p class="text-sm text-gray-500 mb-1">MANAGE</p>
                    <h1 class="text-xl font-bold text-gray-900">All Job Applications</h1>
                <?php endif; ?>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('admin.job.applications.export', isset($job) ? ['job_id' => $job->id] : [])); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export CSV
                </a>
                <a href="<?php echo e(route('admin.job.applications.export.pdf', isset($job) ? ['job_id' => $job->id] : [])); ?>"
   class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition">
    Export PDF
</a>

            </div>
        </div>

        <!-- Stats Bar with Filter -->
        <div class="px-6 py-3 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <span class="text-sm text-gray-600">
                Total: <span class="font-medium text-blue-600"><?php echo e($applications->total()); ?></span> Applications
            </span>
            <form method="GET" action="<?php echo e(isset($job) ? route('admin.jobs.applications', $job->id) : route('admin.job.job_applications')); ?>" class="flex items-center gap-2">
                <?php if(request('per_page')): ?>
                    <input type="hidden" name="per_page" value="<?php echo e(request('per_page')); ?>">
                <?php endif; ?>
                <label for="status" class="text-sm text-gray-600">Filter by Status:</label>
                <select name="status" id="status" onchange="this.form.submit()" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All</option>
                    <option value="new" <?php echo e(request('status') == 'new' ? 'selected' : ''); ?>>New</option>
                    <option value="in_review" <?php echo e(request('status') == 'in_review' ? 'selected' : ''); ?>>In Review</option>
                    <option value="shortlisted" <?php echo e(request('status') == 'shortlisted' ? 'selected' : ''); ?>>Shortlisted</option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    <option value="hired" <?php echo e(request('status') == 'hired' ? 'selected' : ''); ?>>Hired</option>
                </select>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left" id="search_table">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">#</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Applicant</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Contact</th>
                        <?php if(!isset($job)): ?>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Job</th>
                        <?php endif; ?>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Work Rights</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Resume</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Status</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Applied</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $isNew = ($app->status == 'new' || $app->status == null) && $app->created_at->isAfter(now()->subDays(7));
                    ?>
                    <tr class="border-b hover:bg-gray-50 <?php echo e($isNew ? 'bg-green-50' : ''); ?>">
                        <td class="py-3 px-4 text-sm text-gray-500"><?php echo e($applications->firstItem() + $index); ?></td>

                        <td class="py-3 px-4">
                            <div class="font-semibold text-gray-900"><?php echo e($app->name); ?></div>
                        </td>

                        <td class="py-3 px-4">
                            <div class="text-sm">
                                <a href="mailto:<?php echo e($app->email); ?>" class="text-blue-600 hover:underline"><?php echo e($app->email); ?></a>
                            </div>
                            <div class="text-sm text-gray-500"><?php echo e($app->phone ?? '-'); ?></div>
                        </td>

                        <?php if(!isset($job)): ?>
                        <td class="py-3 px-4">
                            <?php if($app->job): ?>
                                <a href="<?php echo e(route('admin.jobs.applications', $app->job->id)); ?>" class="text-blue-600 hover:underline font-medium">
                                    <?php echo e($app->job->title); ?>

                                </a>
                            <?php else: ?>
                                <span class="text-gray-400">N/A</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>

                        <td class="py-3 px-4">
                            <?php if($app->has_work_rights): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Yes
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    Visa
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="py-3 px-4">
                            <?php if($app->resume): ?>
                                <a href="<?php echo e(route('admin.resumes.view', $app->resume)); ?>"
                                   target="_blank"
                                   class="inline-flex items-center text-green-600 hover:text-green-800 text-sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    View
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400 text-sm">No file</span>
                            <?php endif; ?>
                        </td>

                        <td class="py-3 px-4">
                            <?php
                                $status = $app->status ?? 'new';
                                $statusColors = [
                                    'new' => 'bg-blue-100 text-blue-800',
                                    'in_review' => 'bg-yellow-100 text-yellow-800',
                                    'shortlisted' => 'bg-purple-100 text-purple-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'hired' => 'bg-green-100 text-green-800',
                                ];
                                $statusLabels = [
                                    'new' => 'New',
                                    'in_review' => 'In Review',
                                    'shortlisted' => 'Shortlisted',
                                    'rejected' => 'Rejected',
                                    'hired' => 'Hired',
                                ];
                                $statusColor = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                                $statusLabel = $statusLabels[$status] ?? ucfirst($status);
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($statusColor); ?>">
                                <?php echo e($statusLabel); ?>

                            </span>
                        </td>

                        <td class="py-3 px-4 text-sm text-gray-500">
                            <?php echo e($app->created_at->diffForHumans()); ?>

                        </td>

                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('admin.job.applications.show', $app->id)); ?>"
                                   class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-sm transition" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="<?php echo e(route('admin.job.applications.update_status', $app->id)); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <select name="status" onchange="this.form.submit()" class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="new" <?php echo e(($app->status ?? 'new') == 'new' ? 'selected' : ''); ?>>New</option>
                                        <option value="in_review" <?php echo e(($app->status ?? 'new') == 'in_review' ? 'selected' : ''); ?>>In Review</option>
                                        <option value="shortlisted" <?php echo e(($app->status ?? 'new') == 'shortlisted' ? 'selected' : ''); ?>>Shortlisted</option>
                                        <option value="rejected" <?php echo e(($app->status ?? 'new') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                                        <option value="hired" <?php echo e(($app->status ?? 'new') == 'hired' ? 'selected' : ''); ?>>Hired</option>
                                    </select>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e(isset($job) ? 8 : 9); ?>" class="py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p>No applications found</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($applications->hasPages() || $applications->total() > 5): ?>
        <div class="px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <label for="per_page" class="text-sm text-gray-600">Show:</label>
                <select name="per_page" id="per_page" onchange="updatePerPage(this.value)" 
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="5" <?php echo e(request('per_page') == 5 ? 'selected' : ''); ?>>5</option>
                    <option value="10" <?php echo e(request('per_page') == 10 ? 'selected' : ''); ?>>10</option>
                    <option value="25" <?php echo e(request('per_page') == 25 ? 'selected' : ''); ?>>25</option>
                    <option value="50" <?php echo e(request('per_page') == 50 ? 'selected' : ''); ?>>50</option>
                </select>
                <span class="text-sm text-gray-600">per page</span>
            </div>
            <div>
                <?php echo e($applications->links()); ?>

            </div>
        </div>
        <?php endif; ?>
    </div>

</div>

<script>
function updatePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', '1'); // Reset to first page when changing per_page
    window.location.href = url.toString();
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/jobs/job_applications.blade.php ENDPATH**/ ?>