<div>
    <h1 class="mb-6 text-2xl font-bold">Utilisateurs</h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('reset_info')): ?>
        <div class="mb-4 rounded bg-amber-50 p-3 text-sm text-amber-800 ring-1 ring-amber-200"><?php echo e(session('reset_info')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="card mb-4 flex flex-wrap items-center gap-3 p-4">
        <input wire:model.live.debounce.300ms="search" placeholder="Rechercher e-mail ou nom" class="form-input max-w-sm">
        <select wire:model.live="roleFilter" class="form-input max-w-sm">
            <option value="">Tous les rôles</option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($r->value); ?>"><?php echo e($r->label()); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </select>
        <select wire:model.live="statusFilter" class="form-input max-w-sm">
            <option value="">Tous les statuts</option>
            <option value="active">Actif</option>
            <option value="suspended">Suspendu</option>
        </select>
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr><th class="px-3 py-2 text-left">Utilisateur</th><th class="px-3 py-2 text-left">Rôle</th><th class="px-3 py-2 text-left">Statut</th><th class="px-3 py-2 text-left">Dernière connexion</th><th class="px-3 py-2 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-3 py-2">
                            <p class="font-medium"><?php echo e($u->full_name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($u->email); ?></p>
                        </td>
                        <td class="px-3 py-2">
                            <select onchange="window.Livewire.find('<?php echo e($_instance->getId()); ?>').changeRole(<?php echo e($u->id); ?>, this.value)" class="form-input text-xs">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($r->value); ?>" <?php if($u->hasRole($r->value)): echo 'selected'; endif; ?>><?php echo e($r->label()); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </td>
                        <td class="px-3 py-2">
                            <span class="badge <?php echo e($u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo e($u->status); ?>

                            </span>
                        </td>
                        <td class="px-3 py-2 text-gray-500"><?php echo e($u->last_login_at?->diffForHumans() ?? '—'); ?></td>
                        <td class="px-3 py-2 space-x-2 text-right text-xs">
                            <button wire:click="resetPassword(<?php echo e($u->id); ?>)" class="text-brand-600 hover:underline">Réinitialiser MdP</button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($u->status === 'active'): ?>
                                <button wire:click="suspend(<?php echo e($u->id); ?>)" class="text-red-600 hover:underline">Suspendre</button>
                            <?php else: ?>
                                <button wire:click="activate(<?php echo e($u->id); ?>)" class="text-emerald-600 hover:underline">Réactiver</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($users->links()); ?></div>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/admin/users-index.blade.php ENDPATH**/ ?>