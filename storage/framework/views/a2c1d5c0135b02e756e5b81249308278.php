

<?php $__env->startSection('page-heading', 'All Notifications'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <div class="mb-4 rounded-lg border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="mb-4 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
    
    <div class="px-4 sm:px-6 py-4 sm:py-6 border-b border-gray-200">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-0">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-gray-900">All Notifications</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Showing <?php echo e($notifications->firstItem() ?? 0); ?>-<?php echo e($notifications->lastItem() ?? 0); ?> of <?php echo e($notifications->total()); ?> notifications
                </p>
            </div>
            <form action="<?php echo e(route('notifications.mark-all-read')); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    Mark all as read
                </button>
            </form>
        </div>
    </div>

    
    <div class="divide-y divide-gray-200">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="px-4 sm:px-6 py-4 sm:py-5 hover:bg-gray-50 transition-colors <?php echo e(!$notification->read_at ? 'bg-blue-50' : ''); ?>">
                <div class="flex items-start gap-3 sm:gap-4">
                    
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 <?php echo e(!$notification->read_at ? 'text-blue-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM8 17a2 2 0 104 0H8z" />
                        </svg>
                    </div>

                    
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-sm sm:text-base text-gray-900 <?php echo e(!$notification->read_at ? 'font-bold' : ''); ?>">
                                    <?php echo e($notification->title ?? ucfirst(str_replace('_', ' ', $notification->type ?? 'Notification'))); ?>

                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600 mt-1 break-words">
                                    <?php echo e($notification->message ?? 'No message available.'); ?>

                                </p>
                                <p class="text-xs text-gray-400 mt-2">
                                    <?php echo e($notification->created_at ? $notification->created_at->diffForHumans() : 'Just now'); ?>

                                </p>
                            </div>

                            
                            <?php if(!$notification->read_at): ?>
                            <form action="<?php echo e(route('notifications.mark-read', $notification->id)); ?>" method="POST" class="flex-shrink-0">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-xs sm:text-sm text-blue-600 hover:text-blue-700 hover:underline whitespace-nowrap">
                                    Make as read
                                </button>
                            </form>
                            <?php else: ?>
                            <span class="text-xs text-gray-400 whitespace-nowrap">Read</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="px-4 sm:px-6 py-12 sm:py-16 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <p class="text-sm text-gray-500 font-medium">No notifications yet</p>
                <p class="text-xs text-gray-400 mt-1">You'll see notifications here when they arrive.</p>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($notifications->hasPages()): ?>
    <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
        <div class="flex justify-center">
            <?php echo e($notifications->links()); ?>

        </div>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/notifications/index.blade.php ENDPATH**/ ?>