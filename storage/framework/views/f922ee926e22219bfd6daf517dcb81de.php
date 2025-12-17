

<?php $__env->startSection('page-heading', 'Contact Enquiries'); ?>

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

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 mb-1">MANAGE</p>
                <h1 class="text-xl font-bold text-gray-900">Contact Enquiries</h1>
            </div>
        </div>

        
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
            <form method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 <?php echo e(isset($hasStatusColumn) && $hasStatusColumn ? 'lg:grid-cols-4' : 'lg:grid-cols-3'); ?> gap-4">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                               placeholder="Name, Email, Phone or Message..." 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    
                    <?php if(isset($hasStatusColumn) && $hasStatusColumn): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Statuses</option>
                            <option value="new" <?php echo e(request('status') == 'new' ? 'selected' : ''); ?>>New</option>
                            <option value="responded" <?php echo e(request('status') == 'responded' ? 'selected' : ''); ?>>Responded</option>
                            <option value="archived" <?php echo e(request('status') == 'archived' ? 'selected' : ''); ?>>Archived</option>
                        </select>
                    </div>
                    <?php endif; ?>

                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                        <input type="date" name="from" value="<?php echo e(request('from')); ?>" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                        <input type="date" name="to" value="<?php echo e(request('to')); ?>" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Apply Filters
                    </button>
                    <a href="<?php echo e(route('admin.contact_enquiries')); ?>" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-lg transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Stats Bar -->
        <div class="px-6 py-3 bg-gray-50 border-b border-gray-200">
            <span class="text-sm text-gray-600">
                Total: <span class="font-medium text-blue-600"><?php echo e($contacts->total()); ?></span> Enquiries
            </span>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left" id="search_table">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">#</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Name</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Contact</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Message</th>
                        <?php if(isset($hasStatusColumn) && $hasStatusColumn): ?>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Status</th>
                        <?php endif; ?>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Date</th>
                        <th class="py-3 px-4 font-semibold text-gray-700 text-sm">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-500"><?php echo e($contacts->firstItem() + $index); ?></td>

                        <td class="py-3 px-4 font-semibold text-gray-900"><?php echo e($contact->name); ?></td>

                        <td class="py-3 px-4">
                            <div class="text-sm">
                                <a href="mailto:<?php echo e($contact->email); ?>" class="text-blue-600 hover:underline"><?php echo e($contact->email); ?></a>
                            </div>
                            <?php if($contact->phone): ?>
                            <div class="text-sm text-gray-500"><?php echo e($contact->phone); ?></div>
                            <?php endif; ?>
                        </td>

                        <td class="py-3 px-4 max-w-xs">
                            <p class="text-sm text-gray-700 truncate" title="<?php echo e($contact->message); ?>">
                                <?php echo e(Str::limit($contact->message, 60)); ?>

                            </p>
                        </td>

                        <?php if(isset($hasStatusColumn) && $hasStatusColumn): ?>
                        <td class="py-3 px-4">
                            <?php
                                $status = $contact->status ?? 'new';
                                $statusColors = [
                                    'new' => 'bg-blue-100 text-blue-800',
                                    'responded' => 'bg-green-100 text-green-800',
                                    'archived' => 'bg-gray-100 text-gray-800',
                                ];
                                $statusLabels = [
                                    'new' => 'New',
                                    'responded' => 'Responded',
                                    'archived' => 'Archived',
                                ];
                                $statusColor = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                                $statusLabel = $statusLabels[$status] ?? ucfirst($status);
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($statusColor); ?>">
                                <?php echo e($statusLabel); ?>

                            </span>
                        </td>
                        <?php endif; ?>

                        <td class="py-3 px-4 text-sm text-gray-500">
                            <?php echo e($contact->created_at->diffForHumans()); ?>

                        </td>

                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('admin.contact_enquiries.show', $contact->id)); ?>"
                                   class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-sm transition" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <button onclick="openDeleteModal(<?php echo e($contact->id); ?>)"
                                    class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-sm transition" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e(isset($hasStatusColumn) && $hasStatusColumn ? '7' : '6'); ?>" class="py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <p>No enquiries found</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($contacts->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-200">
            <?php echo e($contacts->links()); ?>

        </div>
        <?php endif; ?>
    </div>

</div>


<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl w-96">
        <h2 class="text-xl font-semibold mb-2 text-gray-900">Delete Enquiry?</h2>
        <p class="text-gray-600 mb-6">Are you sure you want to delete this enquiry?</p>

        <form id="deleteForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 rounded transition">
                    Cancel
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded transition">
                    Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Get base URL from Laravel (handles subdirectory automatically)
    const baseUrl = "<?php echo e(url('/')); ?>";
    
    function openDeleteModal(id) {
        document.getElementById("deleteModal").classList.remove("hidden");
        // Build the delete route URL
        document.getElementById("deleteForm").action = baseUrl + "/admin/contacts/delete/" + id;
    }

    function closeDeleteModal() {
        document.getElementById("deleteModal").classList.add("hidden");
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/contact_enquiries.blade.php ENDPATH**/ ?>