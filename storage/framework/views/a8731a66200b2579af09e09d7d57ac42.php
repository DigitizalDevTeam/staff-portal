
<?php $__env->startSection('page-heading', 'Edit Blog'); ?>
<?php $__env->startSection('content'); ?>

<div class="mx-auto">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Post</h1>
        <a href="<?php echo e(route('admin.blogs.index')); ?>" class="text-gray-600 hover:text-gray-900">
            ← Back to Posts
        </a>
    </div>

    <form action="<?php echo e(route('admin.blogs.update', $blog->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Post Content</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="<?php echo e($blog->title); ?>"
                           class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">URL Slug</label>
                    <input type="text" name="slug" value="<?php echo e($blog->slug); ?>"
                           class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                    <textarea name="short_description" rows="3"
                        class="w-full border rounded px-3 py-2 "><?php echo e($blog->short_description); ?></textarea>

                    <label class="block text-sm font-medium text-gray-700 mb-1 mt-4">Content</label>
                    <textarea name="content" rows="10"
                        class="w-full border rounded px-3 py-2 "><?php echo e($blog->content); ?></textarea>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">SEO & Social Media</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input type="text" name="meta_title" value="<?php echo e($blog->meta_title); ?>"
                           class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea name="meta_description" rows="3"
                        class="w-full border rounded px-3 py-2 "><?php echo e($blog->meta_description); ?></textarea>
                </div>

            </div>

            
            <div class="space-y-6">

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Publish Settings</h3>

                    <label class="block text-sm text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2 mb-3">
                        <option value="draft" <?php if($blog->status=='draft'): echo 'selected'; endif; ?>>Draft</option>
                        <option value="active" <?php if($blog->status=='active'): echo 'selected'; endif; ?>>Published</option>
                    </select>

                    <!-- <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="featured" <?php if($blog->featured): echo 'checked'; endif; ?>> Featured Post
                    </label> -->

                    <button class="w-full mt-4 bg-green-600 hover:bg-green-700 text-white rounded py-2 font-medium">
                        Update Post
                    </button>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Categories</h3>

                    <select name="category_id" class="w-full border rounded px-3 py-2">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>" <?php if($blog->category_id==$c->id): echo 'selected'; endif; ?>>
                                <?php echo e($c->title); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Featured Image</h3>

                    <input type="file" name="image" class="w-full border rounded px-3 py-2 bg-white">

                    <?php if($blog->image): ?>
                        <img src="<?php echo e(asset('images/'.$blog->image)); ?>" class="mt-3 rounded border h-32 object-cover">
                    <?php endif; ?>
                </div>

            </div>

        </div>

    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/blogs/edit.blade.php ENDPATH**/ ?>