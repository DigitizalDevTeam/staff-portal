<?php $__env->startSection('page-heading', 'Staff Certifications'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="mb-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">

    
    <div class="px-4 sm:px-6 py-4 sm:py-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-0">
        <div class="flex-1 min-w-0">
            <p class="text-xs sm:text-sm text-gray-500 mb-1">MANAGE</p>
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Certifications</h1>
        </div>
        <a href="<?php echo e(route('admin.certifications.create')); ?>"
            class="bg-green-600 hover:bg-green-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg shadow-sm transition text-sm sm:text-base whitespace-nowrap">
            + Add New
        </a>
    </div>

    
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-200 bg-gray-50">
        <form method="GET" class="space-y-3 sm:space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 sm:gap-4">
                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                           placeholder="Certification name or ID..." 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Staff Member</label>
                    <select name="staff_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Staff</option>
                        <?php $__currentLoopData = $staff ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e(request('staff_id') == $user->id ? 'selected' : ''); ?>>
                                <?php echo e($user->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="valid" <?php echo e(request('status') == 'valid' ? 'selected' : ''); ?>>Valid</option>
                        <option value="expiring" <?php echo e(request('status') == 'expiring' ? 'selected' : ''); ?>>Expiring Soon</option>
                        <option value="expired" <?php echo e(request('status') == 'expired' ? 'selected' : ''); ?>>Expired</option>
                        <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    </select>
                </div>

                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Expiry From</label>
                    <input type="date" name="expiry_from" value="<?php echo e(request('expiry_from')); ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Expiry To</label>
                    <input type="date" name="expiry_to" value="<?php echo e(request('expiry_to')); ?>" 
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
                <a href="<?php echo e(route('admin.certifications.index')); ?>" class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs sm:text-sm font-medium rounded-lg transition w-full sm:w-auto">
                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    <div class="table-responsive overflow-x-auto">
    <table class="w-full text-left" id="search_table">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Staff</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Certification</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">ID</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Issue</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Expiry</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Status</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Pending File</th>
                <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Actions</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            <?php $__currentLoopData = $certifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-900 break-words"><?php echo e($cert->staff?->name ?? 'Deleted Staff'); ?></td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-900 font-medium break-words"><?php echo e($cert->name); ?></td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600"><?php echo e($cert->number ?? '—'); ?></td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600"><?php echo e($cert->issue_date); ?></td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600"><?php echo e($cert->expiry_date); ?></td>

                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                    <?php if($cert->status == 'valid'): ?>
                        <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Valid</span>
                    <?php elseif($cert->status == 'expiring'): ?>
                        <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Expiring Soon</span>
                    <?php elseif($cert->status == 'expired'): ?>
                        <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Expired</span>
                    <?php elseif($cert->status == 'rejected'): ?>
                        <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Rejected</span>
                    <?php else: ?>
                        <span class="inline-block px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Pending</span>
                    <?php endif; ?>
                </td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                    <?php if($cert->pending_document): ?>
                        <a href="<?php echo e(asset($cert->pending_document)); ?>" target="_blank" class="text-blue-600 hover:underline text-xs sm:text-sm">
                            Review File
                        </a>
                    <?php else: ?>
                        <span class="text-gray-400 text-xs sm:text-sm">No Pending</span>
                    <?php endif; ?>
                </td>
                <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                    <div class="flex gap-1 sm:gap-2 flex-wrap">
                        <a href="<?php echo e(route('admin.certifications.edit', $cert->id)); ?>"
                            class="p-1.5 sm:px-3 sm:py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs sm:text-sm transition"
                            title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </a>

                        <button onclick="openModal(<?php echo e($cert->id); ?>)"
                                class="p-1.5 sm:px-3 sm:py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-xs sm:text-sm transition"
                                title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <?php if($cert->pending_document): ?>
                        <form action="<?php echo e(url('/admin/certifications/approve/' . $cert->id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <button class="px-2 sm:px-3 py-1 sm:py-1.5 bg-green-600 hover:bg-green-700 text-white rounded text-xs sm:text-sm transition whitespace-nowrap">
                                Approve
                            </button>
                        </form>

                        <form action="<?php echo e(url('/admin/certifications/reject/' . $cert->id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <button class="px-2 sm:px-3 py-1 sm:py-1.5 bg-gray-600 hover:bg-gray-700 text-white rounded text-xs sm:text-sm transition whitespace-nowrap">
                                Reject
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>

    </table>
    </div>

    
    <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
        <?php echo e($certifications->links()); ?>

    </div>

</div>


<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white p-4 sm:p-6 rounded-lg w-full max-w-sm text-center shadow-lg">
        <h2 class="text-lg sm:text-xl font-semibold mb-2 text-gray-900">Delete Certification?</h2>
        <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6">Are you sure you want to delete this certification?</p>

        <form id="deleteForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>

            <div class="flex flex-col sm:flex-row justify-center gap-2 sm:gap-3">
                <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 rounded text-xs sm:text-sm transition w-full sm:w-auto">Cancel</button>

                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-xs sm:text-sm transition w-full sm:w-auto">Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
// Get base URL from Laravel (handles subdirectory automatically)
const baseUrl = "<?php echo e(url('/')); ?>";

function openModal(id) {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteForm').action = baseUrl + '/admin/certifications/delete/' + id;
}
function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/certifications/index.blade.php ENDPATH**/ ?>