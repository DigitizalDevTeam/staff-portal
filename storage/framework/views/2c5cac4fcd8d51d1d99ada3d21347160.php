<?php $__env->startSection('page-heading', 'Blog Categories'); ?>
<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="mb-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden w-full">

    <div class="px-4 sm:px-6 py-4 sm:py-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="flex-1 min-w-0">
            <p class="text-xs sm:text-sm text-gray-500 mb-1">MANAGE</p>
            <h1 class="text-lg sm:text-xl font-bold text-gray-900 break-words">Blog Categories</h1>
        </div>
        <a href="<?php echo e(route('admin.blog_categories.create')); ?>"
           class="bg-green-600 hover:bg-green-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg shadow-sm transition text-xs sm:text-sm font-medium whitespace-nowrap flex-shrink-0">
            + Add New
        </a>
    </div>

    
    <div class="w-full overflow-x-auto">
        <div class="table-responsive min-w-full">
            <table class="w-full text-left text-xs sm:text-sm text-gray-700" id="search_table" style="min-width: 600px;">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 font-semibold text-gray-700 text-xs sm:text-sm whitespace-nowrap">ID</th>
                        <th class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 font-semibold text-gray-700 text-xs sm:text-sm whitespace-nowrap">Title</th>
                        <th class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 font-semibold text-gray-700 text-xs sm:text-sm">Description</th>
                        <th class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 font-semibold text-gray-700 text-xs sm:text-sm whitespace-nowrap">Created At</th>
                        <th class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 font-semibold text-gray-700 text-xs sm:text-sm whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-xs sm:text-sm text-gray-900 whitespace-nowrap"><?php echo e($category->id); ?></td>
                            <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-xs sm:text-sm text-gray-900 font-medium break-words"><?php echo e($category->title); ?></td>
                            <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-xs sm:text-sm text-gray-600 break-words max-w-xs sm:max-w-md md:max-w-lg"><?php echo e($category->description); ?></td>
                            <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-xs sm:text-sm text-gray-600 whitespace-nowrap"><?php echo e($category->created_at->format('d M, Y')); ?></td>

                            <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-xs sm:text-sm">
                                <div class="flex gap-1 sm:gap-2 whitespace-nowrap">
                                    <a href="<?php echo e(route('admin.blog_categories.edit', $category->id)); ?>"
                                       class="p-1.5 sm:p-2 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs sm:text-sm transition flex items-center justify-center"
                                       title="Edit">
                                       <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                           <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                       </svg>
                                    </a>

                                    <button onclick="openDeleteModal('<?php echo e(route('admin.blog_categories.destroy', $category->id)); ?>')"
                                            class="p-1.5 sm:p-2 bg-red-600 hover:bg-red-700 text-white rounded text-xs sm:text-sm transition flex items-center justify-center"
                                            title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 sm:px-6 py-6 sm:py-8 text-center text-xs sm:text-sm text-gray-500">
                                No categories found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
        <?php echo e($categories->links()); ?>

    </div>

</div>


<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4">
    <div class="bg-white p-4 sm:p-6 rounded-lg w-full max-w-sm text-center shadow-lg">
        <h2 class="text-base sm:text-lg md:text-xl font-semibold mb-2 text-gray-900">Delete Category?</h2>
        <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6 break-words">Are you sure you want to delete this category?</p>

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
function openDeleteModal(url) {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteForm').action = url;
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/blog_categories/index.blade.php ENDPATH**/ ?>