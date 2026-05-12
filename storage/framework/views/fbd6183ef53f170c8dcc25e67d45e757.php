<div>
    <div class="mb-6">
        <a href="<?php echo e(route('client.projects.pages', $page->project_id)); ?>" class="text-sm text-gray-500 hover:underline">← Arborescence</a>
        <h1 class="mt-1 text-2xl font-bold">Édition — <?php echo e($page->name); ?></h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold"><?php echo e($editingId ? 'Modifier le bloc' : 'Ajouter un bloc'); ?></h2>
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="form-label">Type de bloc</label>
                    <select wire:model.live="type" class="form-input">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $contentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t->value); ?>"><?php echo e($t->label()); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label">Titre</label>
                    <input wire:model="title" class="form-input">
                </div>
                <div>
                    <label class="form-label">Sous-titre</label>
                    <input wire:model="subtitle" class="form-input">
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($type, ['text','image','gallery'])): ?>
                    <div>
                        <label class="form-label">Contenu</label>
                        <textarea wire:model="body" rows="8" class="form-input" placeholder="Saisissez votre contenu (HTML basique : gras, italique, liens, listes…)"></textarea>
                        <p class="form-help">Le HTML est filtré pour la sécurité (balises sûres uniquement).</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'image'): ?>
                    <div>
                        <label class="form-label">Image principale</label>
                        <input type="file" wire:model="mainImage" accept="image/*">
                        <input wire:model="caption" class="form-input mt-2" placeholder="Légende">
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'gallery'): ?>
                    <div>
                        <label class="form-label">Images de la galerie</label>
                        <input type="file" wire:model="galleryImages" multiple accept="image/*">
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div>
                    <label class="form-label">Remarque interne</label>
                    <textarea wire:model="note" rows="2" class="form-input"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editingId): ?>
                        <button type="button" wire:click="$set('editingId', null)" class="btn-secondary">Annuler</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <button type="submit" class="btn-primary"><?php echo e($editingId ? 'Mettre à jour' : 'Ajouter'); ?></button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">Blocs existants</h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $page->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="mb-3 rounded border border-gray-200 p-3">
                    <p class="text-xs uppercase text-gray-500"><?php echo e($c->type?->label()); ?></p>
                    <p class="mt-1 font-medium"><?php echo e($c->title ?: '(sans titre)'); ?></p>
                    <div class="mt-2 flex gap-2 text-xs">
                        <button wire:click="edit(<?php echo e($c->id); ?>)" class="text-brand-600 hover:underline">Modifier</button>
                        <button wire:click="delete(<?php echo e($c->id); ?>)" wire:confirm="Supprimer ce bloc ?" class="text-red-600 hover:underline">Supprimer</button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-gray-500">Aucun bloc encore.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/client/content/content-editor.blade.php ENDPATH**/ ?>