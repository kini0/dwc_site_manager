<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="<?php echo e(route('client.projects.index')); ?>" class="text-sm text-gray-500 hover:underline">← Tous mes projets</a>
            <h1 class="mt-1 text-2xl font-bold"><?php echo e($project->name); ?></h1>
            <p class="text-sm text-gray-600"><?php echo e($project->type?->label); ?> · <?php echo e($project->company?->legal_name); ?></p>
        </div>
        <span class="badge bg-<?php echo e($project->status->color()); ?>-100 text-<?php echo e($project->status->color()); ?>-800">
            <?php echo e($project->status->label()); ?>

        </span>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <a href="<?php echo e(route('client.projects.info', $project)); ?>" class="card group p-6 hover:ring-2 hover:ring-brand-300">
            <p class="text-sm text-gray-500">Phase 2</p>
            <h3 class="mt-2 text-lg font-semibold">Informations du site</h3>
            <p class="mt-2 text-sm text-gray-600">Coordonnées, activité, design, mentions légales.</p>
            <span class="mt-4 inline-flex text-sm font-medium text-brand-600 group-hover:underline">Compléter →</span>
        </a>

        <a href="<?php echo e(route('client.projects.pages', $project)); ?>" class="card group p-6 hover:ring-2 hover:ring-brand-300">
            <p class="text-sm text-gray-500">Phase 3</p>
            <h3 class="mt-2 text-lg font-semibold">Arborescence des pages</h3>
            <p class="mt-2 text-sm text-gray-600"><?php echo e($project->pages->count()); ?> pages définies.</p>
            <span class="mt-4 inline-flex text-sm font-medium text-brand-600 group-hover:underline">Organiser →</span>
        </a>

        <div class="card p-6">
            <p class="text-sm text-gray-500">Phase 4</p>
            <h3 class="mt-2 text-lg font-semibold">Contenus des pages</h3>
            <p class="mt-2 text-sm text-gray-600">Édition WYSIWYG, médias et galeries.</p>
            <p class="mt-4 text-xs text-gray-500">Accessible depuis chaque page de l'arborescence.</p>
        </div>
    </div>

    <div class="mt-8 card p-6">
        <h3 class="mb-4 text-lg font-semibold">Chargé de projet</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->projectManager): ?>
            <p class="text-sm"><?php echo e($project->projectManager->full_name); ?> (<?php echo e($project->projectManager->email); ?>)</p>
        <?php else: ?>
            <p class="text-sm text-gray-500">Aucun chargé de projet attribué.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mt-4 flex gap-3">
            <select wire:model="newManagerId" class="form-input max-w-md">
                <option value="">— Choisir un chargé de projet —</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($m->id); ?>"><?php echo e($m->full_name); ?> (<?php echo e($m->email); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <button wire:click="assignManager" class="btn-primary">Attribuer</button>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/client/project/project-show.blade.php ENDPATH**/ ?>