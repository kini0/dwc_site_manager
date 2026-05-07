<?php $__env->startSection('title', 'Mon tableau de bord'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $user = auth()->user();
    $company = $user->companies()->first();
    $projects = $user->companies()->with('projects.type')->get()->pluck('projects')->flatten();
    $needsCompany = ! $company;
    $hasProjects = $projects->count() > 0;
?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Bonjour <?php echo e($user->first_name); ?> 👋</h1>
    <p class="text-sm text-gray-600">Suivez l'avancement de votre site web et complétez les informations nécessaires.</p>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsCompany): ?>
    <div class="mb-6 card border border-amber-200 bg-amber-50 p-6">
        <h2 class="font-semibold text-amber-900">Étape 1 — Compléter mon profil entreprise</h2>
        <p class="mt-2 text-sm text-amber-800">Pour démarrer, indiquez les informations légales et le dirigeant de votre entreprise.</p>
        <a href="<?php echo e(route('client.company.edit')); ?>" class="btn-primary mt-4">Compléter mon profil</a>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="card p-6">
        <p class="text-sm text-gray-500">Mon entreprise</p>
        <p class="mt-2 text-lg font-semibold"><?php echo e($company?->legal_name ?? '—'); ?></p>
        <a href="<?php echo e(route('client.company.edit')); ?>" class="mt-4 block text-sm text-brand-600 hover:underline">Voir / modifier →</a>
    </div>
    <div class="card p-6">
        <p class="text-sm text-gray-500">Projets en cours</p>
        <p class="mt-2 text-3xl font-semibold"><?php echo e($projects->where('status.value', 'in_progress')->count()); ?></p>
        <a href="<?php echo e(route('client.projects.index')); ?>" class="mt-4 block text-sm text-brand-600 hover:underline">Tous mes projets →</a>
    </div>
    <div class="card p-6">
        <p class="text-sm text-gray-500">Action rapide</p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company): ?>
            <a href="<?php echo e(route('client.projects.create')); ?>" class="btn-primary mt-4 w-full">+ Nouveau projet site</a>
        <?php else: ?>
            <p class="mt-2 text-sm text-gray-600">Complétez d'abord votre entreprise.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/client/dashboard.blade.php ENDPATH**/ ?>