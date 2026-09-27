<?php $__env->startSection('title', 'Send a transfer'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Send a transfer</h1>
    <p style="color:#6b7280;font-size:.9rem;">Amounts are in KHR. You'll be taken to ABA PayWay to complete payment.</p>

    <form method="POST" action="<?php echo e(route('payway.initiate')); ?>" novalidate>
        <?php echo csrf_field(); ?>

        <label for="name">Full name</label>
        <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" maxlength="100" required>
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="account_number">Destination account number</label>
        <input id="account_number" name="account_number" type="text" value="<?php echo e(old('account_number')); ?>" maxlength="32" required>
        <?php $__errorArgs = ['account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="amount">Amount (KHR)</label>
        <input id="amount" name="amount" type="number" min="1" step="1" value="<?php echo e(old('amount')); ?>" required>
        <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <button type="submit">Continue to PayWay</button>
    </form>

    <p style="color:#9ca3af;font-size:.75rem;margin-top:1.5rem;">
        Client-side checks above are a convenience only — every field is re-validated on the server
        before anything is signed and sent to PayWay.
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\TestProject\payway-laravel-integration\resources\views/payment/form.blade.php ENDPATH**/ ?>