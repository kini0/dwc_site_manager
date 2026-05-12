<div>
    <h1 class="mb-6 text-2xl font-bold">Tableau de bord administrateur</h1>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card p-5"><p class="text-sm text-gray-500">Projets totaux</p><p class="mt-2 text-3xl font-semibold"><?php echo e($stats['total_projects']); ?></p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">En cours</p><p class="mt-2 text-3xl font-semibold text-blue-600"><?php echo e($stats['projects_in_progress']); ?></p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Validés</p><p class="mt-2 text-3xl font-semibold text-emerald-600"><?php echo e($stats['projects_validated']); ?></p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Livrés</p><p class="mt-2 text-3xl font-semibold text-green-600"><?php echo e($stats['projects_delivered']); ?></p></div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">Répartition par statut</h2>
            <div class="space-y-2 text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statusBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between">
                        <span class="badge bg-<?php echo e($row['color']); ?>-100 text-<?php echo e($row['color']); ?>-800"><?php echo e($row['status']); ?></span>
                        <span class="font-medium"><?php echo e($row['count']); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">Utilisateurs par rôle</h2>
            <ul class="space-y-2 text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stats['role_breakdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex justify-between"><span><?php echo e($role); ?></span><span class="font-medium"><?php echo e($count); ?></span></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
            <p class="mt-4 text-xs text-gray-500">Utilisateurs actifs : <strong><?php echo e($stats['active_users']); ?></strong></p>
        </div>
    </div>

    <div class="mt-8 card p-6">
        <h2 class="mb-4 text-lg font-semibold">Derniers projets</h2>
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr><th class="px-3 py-2 text-left">Projet</th><th class="px-3 py-2 text-left">Type</th><th class="px-3 py-2 text-left">Statut</th><th class="px-3 py-2 text-left">Chargé</th><th class="px-3 py-2 text-left">Créé</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $recentProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-3 py-2"><?php echo e($p->name); ?></td>
                        <td class="px-3 py-2"><?php echo e($p->type?->label); ?></td>
                        <td class="px-3 py-2"><span class="badge bg-<?php echo e($p->status->color()); ?>-100 text-<?php echo e($p->status->color()); ?>-800"><?php echo e($p->status->label()); ?></span></td>
                        <td class="px-3 py-2"><?php echo e($p->projectManager?->full_name ?? '—'); ?></td>
                        <td class="px-3 py-2 text-gray-500"><?php echo e($p->created_at->format('d/m/Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/admin/dashboard.blade.php ENDPATH**/ ?>