<!doctype html>
<html lang="fr" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name')); ?> — Plateforme de création de sites web</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="h-full font-sans text-gray-900">
    <header class="border-b border-gray-100 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="/" class="flex items-center gap-2 text-lg font-semibold text-brand-700">
                <span class="inline-block h-8 w-8 rounded bg-brand-500"></span>
                <?php echo e(config('app.name')); ?>

            </a>
            <div class="flex gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary">Mon tableau de bord</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-gray-700">Connexion</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn-primary">Créer un compte</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </header>

    <section class="mx-auto max-w-5xl px-6 py-24 text-center">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
            Centralisez la création de votre site web
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-gray-600">
            Décrivez votre projet en ligne, nous nous occupons du reste. Une plateforme conçue par
            <strong>Dijon Web Conseil</strong> pour remplacer les échanges manuels par un parcours simple, guidé et collaboratif.
        </p>
        <div class="mt-10 flex items-center justify-center gap-4">
            <a href="<?php echo e(route('register')); ?>" class="btn-primary">Démarrer mon projet</a>
            <a href="<?php echo e(route('login')); ?>" class="btn-secondary">J'ai déjà un compte</a>
        </div>
    </section>

    <section class="bg-gray-50 py-16">
        <div class="mx-auto grid max-w-6xl gap-8 px-6 sm:grid-cols-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ['Profil entreprise', "Centralisez les informations légales, contacts, facturation."],
                ['Brief site',         "Définissez type de site, design, arborescence, contenus."],
                ['Suivi en temps réel',"Suivez l'avancée, échangez avec votre chargé de projet."],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card p-6">
                    <h3 class="text-lg font-semibold text-gray-900"><?php echo e($item[0]); ?></h3>
                    <p class="mt-2 text-sm text-gray-600"><?php echo e($item[1]); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <footer class="bg-white py-8 text-center text-sm text-gray-500">
        © <?php echo e(date('Y')); ?> Dijon Web Conseil — Tous droits réservés.
    </footer>
</body>
</html>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/welcome.blade.php ENDPATH**/ ?>