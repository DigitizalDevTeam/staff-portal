<?php if($paginator->hasPages()): ?>
    <div class="pagination-wrapper">
        <div class="pagination-info">
            Showing <span class="font-medium"><?php echo e($paginator->firstItem()); ?></span> to <span class="font-medium"><?php echo e($paginator->lastItem()); ?></span> of <span class="font-medium"><?php echo e($paginator->total()); ?></span> results
        </div>
        <nav class="pagination-nav">
            <ul class="pagination">
                
                <?php if($paginator->onFirstPage()): ?>
                    <li class="disabled"><span>&lt;</span></li>
                <?php else: ?>
                    <li><a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">&lt;</a></li>
                <?php endif; ?>

                
                <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php if(is_string($element)): ?>
                        <li class="disabled"><span><?php echo e($element); ?></span></li>
                    <?php endif; ?>

                    
                    <?php if(is_array($element)): ?>
                        <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($page == $paginator->currentPage()): ?>
                                <li class="active"><span><?php echo e($page); ?></span></li>
                            <?php else: ?>
                                <li><a href="<?php echo e($url); ?>"><?php echo e($page); ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php if($paginator->hasMorePages()): ?>
                    <li><a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">&gt;</a></li>
                <?php else: ?>
                    <li class="disabled"><span>&gt;</span></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
<?php endif; ?>

<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/pagination/blog.blade.php ENDPATH**/ ?>