<?php $__env->startSection('title', 'Redirecting to PayWay…'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Redirecting to ABA PayWay…</h1>
    <p style="color:#6b7280;">Please wait, you're being taken to the secure checkout page.</p>

    
    <form id="paywayForm" method="POST" action="<?php echo e($action); ?>">
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </form>

    <script>
        document.getElementById('paywayForm').submit();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\TestProject\payway-laravel-integration\resources\views/payment/redirect.blade.php ENDPATH**/ ?>