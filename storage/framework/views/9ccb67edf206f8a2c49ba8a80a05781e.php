
<?php $__env->startSection('page-heading', 'Create Job'); ?>
<?php $__env->startSection('content'); ?>

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mx-auto">
    <div class="px-6 py-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Create Job</h1>
        </div>
        <a href="<?php echo e(route('admin.jobs.index')); ?>" class="text-gray-600 hover:underline">Back</a>
    </div>

    <div class="px-6 py-6">
        <form action="<?php echo e(route('admin.jobs.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Job Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-blue-200" placeholder="Job title" value="<?php echo e(old('title')); ?>" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
                    <input type="text" name="location" class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-blue-200" placeholder="Job location" value="<?php echo e(old('location')); ?>">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Job Type</label>
                    <select name="type" class="w-full border border-gray-300 rounded px-4 py-2">
                        <option value="">Select Type</option>
                        <option value="Full-time" <?php echo e(old('type') == 'Full-time' ? 'selected' : ''); ?>>Full-time</option>
                        <option value="Part-time" <?php echo e(old('type') == 'Part-time' ? 'selected' : ''); ?>>Part-time</option>
                        <option value="Contract" <?php echo e(old('type') == 'Contract' ? 'selected' : ''); ?>>Contract</option>
                        <option value="Casual" <?php echo e(old('type') == 'Casual' ? 'selected' : ''); ?>>Casual</option>
                        <option value="Remote" <?php echo e(old('type') == 'Remote' ? 'selected' : ''); ?>>Remote</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sector</label>
                    <select name="sector" class="w-full border border-gray-300 rounded px-4 py-2">
                        <option value="">Select Sector</option>
                        <option value="Manufacturing" <?php echo e(old('sector') == 'Manufacturing' ? 'selected' : ''); ?>>Manufacturing</option>
                        <option value="Logistics" <?php echo e(old('sector') == 'Logistics' ? 'selected' : ''); ?>>Logistics</option>
                        <option value="Agriculture" <?php echo e(old('sector') == 'Agriculture' ? 'selected' : ''); ?>>Agriculture</option>
                        <option value="Construction" <?php echo e(old('sector') == 'Construction' ? 'selected' : ''); ?>>Construction</option>
                        <option value="Healthcare" <?php echo e(old('sector') == 'Healthcare' ? 'selected' : ''); ?>>Healthcare</option>
                        <option value="Education" <?php echo e(old('sector') == 'Education' ? 'selected' : ''); ?>>Education</option>
                        <option value="IT" <?php echo e(old('sector') == 'IT' ? 'selected' : ''); ?>>IT</option>
                        <option value="Hospitality" <?php echo e(old('sector') == 'Hospitality' ? 'selected' : ''); ?>>Hospitality</option>
                        <option value="Retail" <?php echo e(old('sector') == 'Retail' ? 'selected' : ''); ?>>Retail</option>
                        <option value="Other" <?php echo e(old('sector') == 'Other' ? 'selected' : ''); ?>>Other</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded px-4 py-2">
                        <option value="active" <?php echo e(old('status', 'active') == 'active' ? 'selected' : ''); ?>>Active</option>
                        <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pay Rate / Salary</label>
                    <input type="text" name="salary" class="w-full border border-gray-300 rounded px-4 py-2" placeholder="e.g., $25/hr or $50,000/year" value="<?php echo e(old('salary')); ?>">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Job Description</label>
                <textarea name="description" rows="6" class="w-full border border-gray-300 rounded px-4 py-2" placeholder="Full job details..."><?php echo e(old('description')); ?></textarea>
            </div>

            <div class="flex items-center gap-3">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow-sm transition">Save Job</button>
                <a href="<?php echo e(route('admin.jobs.index')); ?>" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/jobs/create.blade.php ENDPATH**/ ?>