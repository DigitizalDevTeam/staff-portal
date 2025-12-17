
<?php $__env->startSection('page-heading', 'Timesheet Details'); ?>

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

    <?php if(session('error')): ?>
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <a href="<?php echo e(route('admin.timesheets.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Timesheets
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Timesheet #<?php echo e($sheet->id); ?></h1>
            </div>
            <div class="flex items-center gap-3">
                
                <?php if($sheet->status == 'pending'): ?>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        Pending Review
                    </span>
                <?php elseif($sheet->status == 'approved'): ?>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Approved
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        Rejected
                    </span>
                <?php endif; ?>

                
                <?php if($sheet->locked): ?>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        Locked
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            
            
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Assignment Details</h2>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Staff Member</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold">
                                    <?php echo e(strtoupper(substr($sheet->staff->name ?? 'U', 0, 1))); ?>

                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo e($sheet->staff->name ?? 'Unknown'); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo e($sheet->staff->email ?? ''); ?></p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Client</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-semibold">
                                    <?php echo e(strtoupper(substr($sheet->client->name ?? 'U', 0, 1))); ?>

                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo e($sheet->client->name ?? 'Unknown'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Time Information</h2>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-blue-600 font-medium mb-1">Date</p>
                            <p class="text-lg font-bold text-blue-900"><?php echo e(\Carbon\Carbon::parse($sheet->date)->format('M d, Y')); ?></p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-green-600 font-medium mb-1">Start Time</p>
                            <p class="text-lg font-bold text-green-900"><?php echo e(\Carbon\Carbon::parse($sheet->start_time)->format('H:i')); ?></p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-red-600 font-medium mb-1">End Time</p>
                            <p class="text-lg font-bold text-red-900"><?php echo e(\Carbon\Carbon::parse($sheet->end_time)->format('H:i')); ?></p>
                        </div>
                        <div class="bg-purple-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-purple-600 font-medium mb-1">Break</p>
                            <p class="text-lg font-bold text-purple-900"><?php echo e($sheet->break_minutes ?? 0); ?> min</p>
                        </div>
                    </div>
                    
                    <div class="mt-4 bg-gray-900 rounded-lg p-5 text-center">
                        <p class="text-sm text-gray-400 font-medium mb-1">Total Hours Worked</p>
                        <p class="text-3xl font-bold text-white"><?php echo e(number_format($sheet->total_hours, 2)); ?> <span class="text-lg font-normal text-gray-400">hours</span></p>
                    </div>
                </div>
            </div>

            
            <?php if($sheet->notes): ?>
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Staff Notes</h2>
                </div>
                <div class="px-6 py-4">
                    <p class="text-gray-700 whitespace-pre-line"><?php echo e($sheet->notes); ?></p>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-yellow-50">
                    <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                        Admin Notes
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Add notes for corrections, adjustments, or internal comments.</p>
                </div>
                <div class="px-6 py-4">
                    <form action="<?php echo e(route('admin.timesheets.notes', $sheet->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <textarea 
                            name="admin_notes" 
                            rows="4"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter admin notes here (e.g., correction reasons, adjustments, etc.)..."
                        ><?php echo e($sheet->admin_notes); ?></textarea>
                        
                        <div class="mt-3 flex justify-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Save Notes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="space-y-6">
            
            
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Actions</h2>
                </div>
                <div class="px-6 py-4 space-y-3">
                    <?php if($sheet->status == 'pending'): ?>
                        <form action="<?php echo e(route('admin.timesheets.approve', $sheet->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg font-medium transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Approve Timesheet
                            </button>
                        </form>
                        
                        <form action="<?php echo e(route('admin.timesheets.reject', $sheet->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white py-3 px-4 rounded-lg font-medium transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Reject Timesheet
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="bg-gray-100 rounded-lg p-4 text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm text-gray-600 font-medium">This timesheet has been processed and is now locked.</p>
                            <p class="text-xs text-gray-500 mt-1">No further changes can be made.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Submission Info</h2>
                </div>
                <div class="px-6 py-4 space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Submitted On</label>
                        <p class="text-gray-900"><?php echo e($sheet->created_at->format('M d, Y - h:i A')); ?></p>
                    </div>
                    <?php if($sheet->updated_at != $sheet->created_at): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Last Updated</label>
                        <p class="text-gray-900"><?php echo e($sheet->updated_at->format('M d, Y - h:i A')); ?></p>
                    </div>
                    <?php endif; ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Timesheet ID</label>
                        <p class="text-gray-900 font-mono">#<?php echo e($sheet->id); ?></p>
                    </div>
                </div>
            </div>

            
            <?php
                $relatedSheets = \App\Models\Timesheet::where('staff_id', $sheet->staff_id)
                    ->where('id', '!=', $sheet->id)
                    ->orderBy('date', 'DESC')
                    ->limit(3)
                    ->get();
            ?>
            <?php if($relatedSheets->count() > 0): ?>
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Other Timesheets by <?php echo e($sheet->staff->name); ?></h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php $__currentLoopData = $relatedSheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.timesheets.show', $related->id)); ?>" class="block px-6 py-3 hover:bg-gray-50 transition">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900"><?php echo e(\Carbon\Carbon::parse($related->date)->format('M d, Y')); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e($related->client->name ?? 'Unknown'); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900"><?php echo e($related->total_hours); ?> hrs</p>
                                <?php if($related->status == 'pending'): ?>
                                    <span class="text-xs text-yellow-600">Pending</span>
                                <?php elseif($related->status == 'approved'): ?>
                                    <span class="text-xs text-green-600">Approved</span>
                                <?php else: ?>
                                    <span class="text-xs text-red-600">Rejected</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/timesheets/show.blade.php ENDPATH**/ ?>