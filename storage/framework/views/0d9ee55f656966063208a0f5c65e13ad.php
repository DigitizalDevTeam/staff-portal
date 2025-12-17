

<?php $__env->startSection('page-heading', $member ? 'Edit Staff Member' : 'Add Staff Member'); ?>

<?php $__env->startSection('content'); ?>

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mx-auto">
    <div class="px-6 py-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-gray-900"><?php echo e($member ? 'Edit Staff Member' : 'Add Staff Member'); ?></h1>
        </div>
        <a href="<?php echo e(route('admin.staff.index')); ?>" class="text-gray-600 hover:underline">Back</a>
    </div>

    <div class="px-6 py-6">
        <?php if($errors->any()): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-4 text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e($member ? route('admin.staff.update', $member->id) : route('admin.staff.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php if($member): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <!-- Personal Details Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Personal Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="<?php echo e(old('name', $member->name ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="<?php echo e(old('email', $member->email ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="<?php echo e(old('date_of_birth', $member->date_of_birth ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                        <input type="tel" name="phone" value="<?php echo e(old('phone', $member->phone ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Address</label>
                        <textarea name="address" rows="2" class="w-full border border-gray-300 p-2 rounded"><?php echo e(old('address', $member->address ?? '')); ?></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_name" value="<?php echo e(old('emergency_contact_name', $member->emergency_contact_name ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Emergency Contact Phone</label>
                        <input type="tel" name="emergency_contact_phone" value="<?php echo e(old('emergency_contact_phone', $member->emergency_contact_phone ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded">
                    </div>
                </div>
            </div>

            <!-- Employment Details Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Employment Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                        <select name="role" class="w-full border border-gray-300 p-2 rounded" required>
                            <option value="staff" <?php echo e(old('role', $member->role ?? 'staff') == 'staff' ? 'selected' : ''); ?>>Staff</option>
                            <option value="admin" <?php echo e(old('role', $member->role ?? '') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Staff ID</label>
                        <input type="text" name="staff_id" value="<?php echo e(old('staff_id', $member->staff_id ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded" placeholder="e.g., STF001">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Job Role / Position</label>
                        <input type="text" name="job_role" value="<?php echo e(old('job_role', $member->job_role ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded" placeholder="e.g., Senior Developer, HR Manager">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="<?php echo e(old('start_date', $member->start_date ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Work Type</label>
                        <select name="work_type" class="w-full border border-gray-300 p-2 rounded">
                            <option value="">Select Work Type</option>
                            <option value="full-time" <?php echo e(old('work_type', $member->work_type ?? '') == 'full-time' ? 'selected' : ''); ?>>Full-Time</option>
                            <option value="part-time" <?php echo e(old('work_type', $member->work_type ?? '') == 'part-time' ? 'selected' : ''); ?>>Part-Time</option>
                            <option value="contract" <?php echo e(old('work_type', $member->work_type ?? '') == 'contract' ? 'selected' : ''); ?>>Contract</option>
                            <option value="casual" <?php echo e(old('work_type', $member->work_type ?? '') == 'casual' ? 'selected' : ''); ?>>Casual</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pay Rate</label>
                        <input type="number" name="pay_rate" step="0.01" value="<?php echo e(old('pay_rate', $member->pay_rate ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded" placeholder="0.00">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Current Assignment</label>
                        <input type="text" name="current_assignment" value="<?php echo e(old('current_assignment', $member->current_assignment ?? '')); ?>" class="w-full border border-gray-300 p-2 rounded" placeholder="Current project or assignment">
                    </div>
                </div>
            </div>

            <!-- Account Settings Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Account Settings</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                        <select name="status" class="w-full border border-gray-300 p-2 rounded" required>
                            <option value="Active" <?php echo e(old('status', $member->status ?? 'Active') == 'Active' ? 'selected' : ''); ?>>Active</option>
                            <option value="Inactive" <?php echo e(old('status', $member->status ?? '') == 'Inactive' ? 'selected' : ''); ?>>Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password
                            <?php if($member): ?>
                                <span class="text-gray-500 text-sm">(Leave blank to keep old password)</span>
                            <?php else: ?>
                                <span class="text-red-500 text-sm">*</span>
                                <span class="text-gray-500 text-sm">(Required - Staff will use this to login)</span>
                            <?php endif; ?>
                        </label>
                        <input type="password" name="password" class="w-full border border-gray-300 p-2 rounded" <?php echo e(!$member ? 'required' : ''); ?>>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password
                            <?php if(!$member): ?>
                                <span class="text-red-500 text-sm">*</span>
                            <?php else: ?>
                                <span class="text-gray-500 text-sm">(Required if changing password)</span>
                            <?php endif; ?>
                        </label>
                        <input type="password" name="password_confirmation" class="w-full border border-gray-300 p-2 rounded" <?php echo e(!$member ? 'required' : ''); ?>>
                    </div>
                </div>
            </div>

            <!-- Internal Notes Section (Admin Only) -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Internal Notes (Admin Only)</h2>
                <p class="text-sm text-gray-500 mb-2">These notes are only visible to administrators and will not be shown to staff members.</p>
                <textarea name="internal_notes" rows="4" class="w-full border border-gray-300 p-2 rounded" placeholder="Add any internal notes about this staff member..."><?php echo e(old('internal_notes', $member->internal_notes ?? '')); ?></textarea>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t">
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"><?php echo e($member ? 'Update Staff Member' : 'Create Staff Member'); ?></button>
                <a href="<?php echo e(route('admin.staff.index')); ?>" class="text-gray-600 hover:underline">Cancel</a>
            </div>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/staff/form.blade.php ENDPATH**/ ?>