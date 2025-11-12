
<?php $__env->startSection('content'); ?>
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title"><?php echo e($product->name); ?></h5>
            <p class="card-text"><?php echo e($product->description); ?></p>
            <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="btn btn-sm btn-warning">Edit</a>
            <form action="<?php echo e(route('products.destroy', $product->id)); ?>" method="POST" style="display: inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lab2_PC17\Desktop\crud\resources\views/products/show.blade.php ENDPATH**/ ?>