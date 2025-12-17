

<?php $__env->startSection('page-heading', 'View Enquiry'); ?>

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
                <a href="<?php echo e(route('admin.contact_enquiries')); ?>" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Enquiries
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Enquiry #<?php echo e($contact->id); ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">ID: #<?php echo e($contact->id); ?></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Contact Details -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Contact Information</h2>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Full Name</label>
                            <p class="text-lg font-semibold text-gray-900"><?php echo e($contact->name); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                            <a href="mailto:<?php echo e($contact->email); ?>" class="text-blue-600 hover:text-blue-800">
                                <?php echo e($contact->email); ?>

                            </a>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Phone</label>
                            <?php if($contact->phone): ?>
                                <a href="tel:<?php echo e($contact->phone); ?>" class="text-blue-600 hover:text-blue-800">
                                    <?php echo e($contact->phone); ?>

                                </a>
                            <?php else: ?>
                                <span class="text-gray-400">Not provided</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Received On</label>
                            <p class="text-gray-900"><?php echo e($contact->created_at->format('M d, Y - h:i A')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Message</h2>
                </div>
                <div class="px-6 py-4">
                    <p class="text-gray-700 whitespace-pre-line leading-relaxed"><?php echo e($contact->message); ?></p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Actions</h2>
                </div>
                <div class="px-6 py-4 space-y-2">
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo e($contact->email); ?>&su=Re:%20Your%20Enquiry"
   target="_blank"
   rel="noopener"
                       class="flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Reply via Email
                    </a>
                    <?php if($contact->phone): ?>
                    <a href="tel:<?php echo e($contact->phone); ?>" 
                       class="flex items-center justify-center gap-2 w-full border border-blue-600 text-blue-600 hover:bg-blue-50 py-2 px-4 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Call
                    </a>
                    <?php endif; ?>

                    <!-- Status Section -->
                    <?php if(isset($hasStatusColumn) && $hasStatusColumn): ?>
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <?php
                            $currentStatus = $contact->status ?? 'new';
                        ?>
                        <form method="POST" action="<?php echo e(route('admin.contact_enquiries.update_status', $contact->id)); ?>" class="space-y-2">
                            <?php echo csrf_field(); ?>
                            <select name="status" onchange="this.form.submit()" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="new" <?php echo e($currentStatus == 'new' ? 'selected' : ''); ?>>New</option>
                                <option value="responded" <?php echo e($currentStatus == 'responded' ? 'selected' : ''); ?>>Mark as Responded</option>
                                <option value="archived" <?php echo e($currentStatus == 'archived' ? 'selected' : ''); ?>>Archive</option>
                            </select>
                        </form>
                        <p class="text-xs text-gray-500 mt-2">Change status to mark enquiry as responded or archive it.</p>
                    </div>
                    <?php endif; ?>

                    <button onclick="openDeleteModal()" class="flex items-center justify-center gap-2 w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition mt-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Enquiry
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl w-96">
        <h2 class="text-xl font-semibold mb-2 text-gray-900">Delete Enquiry?</h2>
        <p class="text-gray-600 mb-6">Are you sure you want to delete this enquiry? This action cannot be undone.</p>

        <form action="<?php echo e(route('admin.contact_enquiries.destroy', $contact->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 rounded transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded transition">
                    Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDeleteModal() {
        document.getElementById("deleteModal").classList.remove("hidden");
    }

    function closeDeleteModal() {
        document.getElementById("deleteModal").classList.add("hidden");
    }
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/contact_enquiries_show.blade.php ENDPATH**/ ?>