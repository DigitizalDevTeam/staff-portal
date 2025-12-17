

<?php $__env->startSection('page-heading', 'Application Details'); ?>

<?php $__env->startSection('content'); ?>

<div class="max-w-4xl mx-auto">

    <?php if(session('success')): ?>
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <a href="<?php echo e(route('admin.job.job_applications')); ?>" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Applications
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Application #<?php echo e($application->id); ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">ID: #<?php echo e($application->id); ?></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Applicant Details -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Applicant Information</h2>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Full Name</label>
                            <p class="text-lg font-semibold text-gray-900"><?php echo e($application->name); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                            <a href="mailto:<?php echo e($application->email); ?>" class="text-blue-600 hover:text-blue-800">
                                <?php echo e($application->email); ?>

                            </a>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Phone</label>
                            <a href="tel:<?php echo e($application->phone); ?>" class="text-blue-600 hover:text-blue-800">
                                <?php echo e($application->phone ?? 'Not provided'); ?>

                            </a>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Applied On</label>
                            <p class="text-gray-900"><?php echo e($application->created_at->format('M d, Y - h:i A')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Work Rights -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Work Rights / Visa Status</h2>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center gap-3 mb-3">
                        <?php if($application->has_work_rights): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Has Work Rights
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                Visa / Work Permit Required
                            </span>
                        <?php endif; ?>
                    </div>
                    <?php if($application->work_rights_details): ?>
                        <div class="mt-2">
                            <label class="block text-sm font-medium text-gray-500 mb-1">Details</label>
                            <p class="text-gray-700"><?php echo e($application->work_rights_details); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Cover Message -->
            <?php if($application->cover_message): ?>
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Cover Message</h2>
                </div>
                <div class="px-6 py-4">
                    <p class="text-gray-700 whitespace-pre-line"><?php echo e($application->cover_message); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Job Details -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Applied For</h2>
                </div>
                <div class="px-6 py-4">
                    <?php if($application->job): ?>
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo e($application->job->title); ?></h3>
                        <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                            <?php if($application->job->location): ?>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <?php echo e($application->job->location); ?>

                                </span>
                            <?php endif; ?>
                            <?php if($application->job->type): ?>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <?php echo e($application->job->type); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('admin.jobs.edit', $application->job->id)); ?>" class="inline-flex items-center mt-3 text-sm text-blue-600 hover:text-blue-800">
                            View Job Details
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    <?php else: ?>
                        <p class="text-gray-500">Job no longer available</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Additional Details -->
            <?php if($application->message): ?>
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Additional Information</h2>
                </div>
                <div class="px-6 py-4">
                    <p class="text-gray-700 whitespace-pre-line"><?php echo e($application->message); ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- GDPR Consent -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Privacy Consent</h2>
                </div>
                <div class="px-6 py-4">
                    <?php if($application->gdpr_consent): ?>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">GDPR Consent Given</p>
                                <?php if($application->gdpr_consent_at): ?>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo e($application->gdpr_consent_at->format('M d, Y - h:i A')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">No consent recorded</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Resume -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Resume / CV</h2>
                </div>
                <div class="px-6 py-4">
                    <?php if($application->resume): ?>
                        <a href="<?php echo e(route('admin.resumes.view', $application->resume)); ?>" 
                           target="_blank" 
                           class="flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            View Resume
                        </a>
                        <a href="<?php echo e(route('admin.resumes.view', $application->resume)); ?>" 
                           download 
                           class="flex items-center justify-center gap-2 w-full mt-2 border border-gray-300 hover:bg-gray-50 text-gray-700 py-3 px-4 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Download Resume
                        </a>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No resume uploaded</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Application Status</h2>
                </div>
                <div class="px-6 py-4">
                    <?php
                        $status = $application->status ?? 'new';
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
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-500 mb-2">Current Status</label>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium <?php echo e($statusColor); ?>">
                            <?php echo e($statusLabel); ?>

                        </span>
                    </div>
                    <form method="POST" action="<?php echo e(route('admin.job.applications.update_status', $application->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <label class="block text-sm font-medium text-gray-500 mb-2">Update Status</label>
                        <select name="status" onchange="this.form.submit()" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="new" <?php echo e($status == 'new' ? 'selected' : ''); ?>>New</option>
                            <option value="in_review" <?php echo e($status == 'in_review' ? 'selected' : ''); ?>>In Review</option>
                            <option value="shortlisted" <?php echo e($status == 'shortlisted' ? 'selected' : ''); ?>>Shortlisted</option>
                            <option value="rejected" <?php echo e($status == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                            <option value="hired" <?php echo e($status == 'hired' ? 'selected' : ''); ?>>Hired</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Actions</h2>
                </div>
                <div class="px-6 py-4 space-y-2">
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo e($application->email); ?>" 
                    target="_blank"
  rel="noopener"
                    class="flex items-center justify-center gap-2 w-full border border-blue-600 text-blue-600 hover:bg-blue-50 py-2 px-4 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Send Email
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/jobs/show_application.blade.php ENDPATH**/ ?>