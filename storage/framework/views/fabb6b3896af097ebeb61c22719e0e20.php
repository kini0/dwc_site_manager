<div>
    <h1 class="mb-6 text-2xl font-bold">Journalisation & audit</h1>

    <div class="card mb-4 p-4">
        <input wire:model.live.debounce.300ms="logName" placeholder="Filtrer par log_name (ex: default)" class="form-input max-w-sm">
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr><th class="px-3 py-2 text-left">Date</th><th class="px-3 py-2 text-left">Log</th><th class="px-3 py-2 text-left">Action</th><th class="px-3 py-2 text-left">Sujet</th><th class="px-3 py-2 text-left">Acteur</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-3 py-2 text-gray-500"><?php echo e($a->created_at->format('d/m/Y H:i')); ?></td>
                        <td class="px-3 py-2"><?php echo e($a->log_name); ?></td>
                        <td class="px-3 py-2"><?php echo e($a->event ?? $a->description); ?></td>
                        <td class="px-3 py-2 text-xs"><?php echo e(class_basename($a->subject_type)); ?> #<?php echo e($a->subject_id); ?></td>
                        <td class="px-3 py-2 text-xs"><?php echo e($a->causer?->email ?? 'system'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($activities->links()); ?></div>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/admin/logs-viewer.blade.php ENDPATH**/ ?>