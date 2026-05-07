<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Mes projets</h1>
        <a href="<?php echo e(route('client.projects.create')); ?>" class="btn-primary">+ Nouveau projet</a>
    </div>

    <div class="card mb-4 flex flex-wrap items-center gap-3 p-4">
        <input wire:model.live.debounce.300ms="search" placeholder="Rechercher..." class="form-input max-w-xs">
        <select wire:model.live="statusFilter" class="form-input max-w-xs">
            <option value="">Tous les statuts</option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Enums\ProjectStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s->value); ?>"><?php echo e($s->label()); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </select>
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 text-left text-xs font-medium uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Projet</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Chargé de projet</th>
                    <th class="px-4 py-3">Créé le</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 font-medium">
                            <a href="<?php echo e(route('client.projects.show', $project)); ?>" class="text-brand-700 hover:underline"><?php echo e($project->name); ?></a>
                        </td>
                        <td class="px-4 py-3"><?php echo e($project->type?->label); ?></td>
                        <td class="px-4 py-3">
                            <span class="badge bg-<?php echo e($project->status->color()); ?>-100 text-<?php echo e($project->status->color()); ?>-800">
                                <?php echo e($project->status->label()); ?>

                            </span>
                        </td>
                        <td class="px-4 py-3"><?php echo e($project->projectManager?->full_name ?? '—'); ?></td>
                        <td class="px-4 py-3 text-gray-500"><?php echo e($project->created_at->format('d/m/Y')); ?></td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="delete(<?php echo e($project->id); ?>)" wire:confirm="Supprimer ce projet ?" class="text-xs text-red-600 hover:underline">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-gray-500">Aucun projet pour le moment.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($projects->links()); ?></div>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/client/project/projects-index.blade.php ENDPATH**/ ?>