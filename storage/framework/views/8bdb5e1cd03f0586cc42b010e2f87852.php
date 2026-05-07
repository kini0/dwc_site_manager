<!doctype html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', config('app.name')); ?></title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="flex h-full items-center justify-center font-sans text-gray-900 antialiased">
    <div class="w-full max-w-md p-6">
        <div class="mb-8 text-center">
            <a href="/" class="inline-flex items-center gap-2 text-2xl font-bold text-brand-700">
                <span class="inline-block h-8 w-8 rounded bg-brand-500"></span>
                <?php echo e(config('app.name')); ?>

            </a>
        </div>
        <div class="rounded-lg bg-white p-8 shadow ring-1 ring-gray-200">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/layouts/guest.blade.php ENDPATH**/ ?>