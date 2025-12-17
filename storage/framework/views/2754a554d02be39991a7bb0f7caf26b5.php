
<?php $__env->startSection('page-heading', 'Create Blog'); ?>
<?php $__env->startSection('content'); ?>

<div class="mx-auto">
    
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create New Post</h1>
        <a href="<?php echo e(route('admin.blogs.index')); ?>" class="text-gray-600 hover:text-gray-900">
            ← Back to Posts
        </a>
    </div>

    <form action="<?php echo e(route('admin.blogs.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            
            <div class="lg:col-span-2 space-y-6">

                
                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Post Content</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" class="w-full mb-4 border rounded px-3 py-2 "
                           placeholder="Enter post title...">

                    <label class="block text-sm font-medium text-gray-700 mb-1">URL Slug</label>
                    <input type="text" name="slug" class="w-full mb-4 border rounded px-3 py-2 "
                           placeholder="auto-generated">

                    <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                    <textarea name="short_description" rows="3" class="w-full border rounded px-3 py-2 "
                              placeholder="Short preview text..."></textarea>

                    <label class="block text-sm font-medium text-gray-700 mb-1 mt-4">Content</label>
                    <textarea name="content" rows="10" class="w-full border rounded px-3 py-2 "
                              placeholder="Write full post..."></textarea>
                </div>

                
                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">SEO & Social Media</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input type="text" name="meta_title" class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea name="meta_description" rows="3" class="w-full border rounded px-3 py-2 "></textarea>
                </div>

            </div>

            
            <div class="space-y-6">

                
                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Publish Settings</h3>

                    <label class="block text-sm text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2 mb-3">
                        <option value="draft">Draft</option>
                        <option value="active">Published</option>
                    </select>

                    <!-- <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="featured"> Featured Post
                    </label> -->

                    <button class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white rounded py-2 font-medium">
                        Save Post
                    </button>
                </div>

                
                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Categories</h3>

                    <select name="category_id" class="w-full border rounded px-3 py-2">
                        <option value="">Select category...</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->title); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Featured Image</h3>

                    <input type="file" name="image" class="w-full border rounded px-3 py-2 bg-white">
                </div>

                
                <!-- <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Tags</h3>
                    <input type="text" class="w-full border rounded px-3 py-2" placeholder="Add tags...">
                </div> -->

            </div>

        </div>

    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/blogs/create.blade.php ENDPATH**/ ?>