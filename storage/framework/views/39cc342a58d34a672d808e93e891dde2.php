<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'KhmerFP — Transfer'); ?></title>
    <style>
        :root { color-scheme: light; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f5f6f8; margin: 0; padding: 2rem 1rem; color: #1a1a1a;
        }
        .card {
            max-width: 480px; margin: 0 auto; background: #fff; border-radius: 12px;
            padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }
        h1 { font-size: 1.35rem; margin-top: 0; }
        label { display: block; font-weight: 600; font-size: .85rem; margin: 1rem 0 .35rem; }
        input {
            width: 100%; padding: .65rem .75rem; border: 1px solid #d0d3d8; border-radius: 8px;
            font-size: 1rem; box-sizing: border-box;
        }
        input:focus { outline: 2px solid #2563eb; border-color: transparent; }
        .error { color: #b91c1c; font-size: .8rem; margin-top: .3rem; }
        button {
            margin-top: 1.5rem; width: 100%; padding: .75rem; border: 0; border-radius: 8px;
            background: #2563eb; color: #fff; font-size: 1rem; font-weight: 600; cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .status { display: inline-block; padding: .25rem .6rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
        .status.success { background: #dcfce7; color: #166534; }
        .status.failed, .status.cancelled { background: #fee2e2; color: #991b1b; }
        .status.pending { background: #fef9c3; color: #854d0e; }
        dl { display: grid; grid-template-columns: auto 1fr; gap: .35rem 1rem; font-size: .9rem; }
        dt { color: #6b7280; }
        dd { margin: 0; font-weight: 500; }
        a.button-link {
            display: inline-block; margin-top: 1.5rem; text-decoration: none; color: #2563eb; font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>
<?php /**PATH D:\TestProject\payway-laravel-integration\resources\views/layouts/app.blade.php ENDPATH**/ ?>