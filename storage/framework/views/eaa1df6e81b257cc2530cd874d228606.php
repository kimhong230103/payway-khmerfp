

<?php $__env->startSection('title', 'Scan to pay — KhmerFP'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Scan with ABA Mobile to pay</h1>
    <p style="color:#6b7280;">Transaction <strong><?php echo e($transaction->tran_id); ?></strong> —
        <?php echo e(number_format($transaction->amount)); ?> <?php echo e($transaction->currency); ?></p>

    <?php if($qrImage): ?>
        <img src="<?php echo e($qrImage); ?>" alt="ABA PayWay QR code" style="display:block;margin:1rem auto;max-width:260px;">
    <?php endif; ?>

    <?php if($deeplink): ?>
        <a class="button-link" href="<?php echo e($deeplink); ?>" style="display:block;text-align:center;background:#2563eb;color:#fff;padding:.75rem;border-radius:8px;text-decoration:none;font-weight:600;">
            Open ABA Mobile app
        </a>
    <?php endif; ?>

    <p id="waitingText" style="text-align:center;color:#6b7280;margin-top:1.5rem;">
        Waiting for payment confirmation…
    </p>

    <script>
        const successUrl = <?php echo json_encode(route('payway.success', ['tran_id' => $transaction->tran_id]), 512) ?>;
        const cancelUrl = <?php echo json_encode(route('payway.cancel', ['tran_id' => $transaction->tran_id]), 512) ?>;
        const statusUrl = <?php echo json_encode(route('payway.status', $transaction->tran_id), 512) ?>;

        const poll = setInterval(async () => {
            try {
                const res = await fetch(statusUrl);
                const body = await res.json();

                if (body.status === 'success') {
                    clearInterval(poll);
                    window.location.href = successUrl;
                } else if (body.status === 'failed' || body.status === 'cancelled') {
                    clearInterval(poll);
                    window.location.href = cancelUrl;
                }
            } catch (e) {}
        }, 3000);
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\TestProject\payway-laravel-integration\resources\views/payment/checkout.blade.php ENDPATH**/ ?>