<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Profil entreprise</h1>
        <span class="text-sm text-gray-500">Étape <?php echo e($step); ?> / <?php echo e($totalSteps); ?></span>
    </div>

    <div class="mb-6 flex h-2 overflow-hidden rounded-full bg-gray-200">
        <div class="bg-brand-600 transition-all" style="width: <?php echo e(($step / $totalSteps) * 100); ?>%"></div>
    </div>

    <form wire:submit="save" class="card p-6 space-y-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 1): ?>
            <h2 class="text-lg font-semibold">Section 1 — Informations entreprise</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Nom de l'entreprise *</label>
                    <input wire:model.live.debounce.500ms="legal_name" class="form-input">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['legal_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div>
                    <label class="form-label">Nom commercial</label>
                    <input wire:model.live.debounce.500ms="trade_name" class="form-input">
                </div>
                <div>
                    <label class="form-label">Forme juridique *</label>
                    <select wire:model.live="legal_form" class="form-input">
                        <option>SARL</option><option>SAS</option><option>SASU</option>
                        <option>EURL</option><option>EI</option><option>Auto-entrepreneur</option>
                        <option>Association</option><option>Autre</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">SIRET *</label>
                    <input wire:model.live.debounce.500ms="siret" class="form-input" maxlength="14">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['siret'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div>
                <label class="form-label">Adresse du siège *</label>
                <textarea wire:model.live.debounce.500ms="hq_address" class="form-input" rows="2"></textarea>
            </div>
            <div>
                <label class="form-label">Adresse de facturation (si différente)</label>
                <textarea wire:model.live.debounce.500ms="billing_address" class="form-input" rows="2"></textarea>
            </div>

            <fieldset class="rounded border border-gray-200 p-4">
                <legend class="text-sm font-medium">Contact commercial *</legend>
                <div class="grid gap-3 sm:grid-cols-3">
                    <input wire:model.live.debounce.500ms="commercial_contact.name" class="form-input" placeholder="Nom prénom">
                    <input wire:model.live.debounce.500ms="commercial_contact.email" type="email" class="form-input" placeholder="E-mail">
                    <input wire:model.live.debounce.500ms="commercial_contact.phone" class="form-input" placeholder="Téléphone">
                </div>
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Mode de règlement *</label>
                    <select wire:model.live="payment_method" class="form-input">
                        <option value="virement">Virement</option>
                        <option value="prelevement">Prélèvement</option>
                        <option value="cb">Carte bancaire</option>
                        <option value="cheque">Chèque</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Fréquence de règlement *</label>
                    <select wire:model.live="billing_frequency" class="form-input">
                        <option value="monthly">Mensuelle</option>
                        <option value="yearly">Annuelle</option>
                        <option value="other">Autre</option>
                    </select>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($billing_frequency === 'other'): ?>
                <div>
                    <label class="form-label">Précisez la fréquence</label>
                    <input wire:model.live.debounce.500ms="billing_frequency_other" class="form-input">
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 2): ?>
            <h2 class="text-lg font-semibold">Section 2 — Dirigeant</h2>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="form-label">Civilité *</label>
                    <select wire:model.live="civility" class="form-input">
                        <option>M</option><option>Mme</option><option>Mx</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Prénom *</label>
                    <input wire:model.live.debounce.500ms="director_first_name" class="form-input">
                </div>
                <div>
                    <label class="form-label">Nom *</label>
                    <input wire:model.live.debounce.500ms="director_last_name" class="form-input">
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Date de naissance *</label>
                    <input wire:model.live="birth_date" type="date" class="form-input">
                </div>
                <div>
                    <label class="form-label">E-mail *</label>
                    <input wire:model.live.debounce.500ms="director_email" type="email" class="form-input">
                </div>
                <div>
                    <label class="form-label">Téléphone fixe</label>
                    <input wire:model.live.debounce.500ms="phone_landline" class="form-input">
                </div>
                <div>
                    <label class="form-label">Téléphone mobile *</label>
                    <input wire:model.live.debounce.500ms="phone_mobile" class="form-input">
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex items-center justify-between pt-4 border-t">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step > 1): ?>
                <button type="button" wire:click="previousStep" class="btn-secondary">← Précédent</button>
            <?php else: ?>
                <span></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step < $totalSteps): ?>
                <button type="button" wire:click="nextStep" class="btn-primary">Suivant →</button>
            <?php else: ?>
                <button type="submit" class="btn-primary">Enregistrer</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <p class="text-xs text-gray-400">Sauvegarde automatique activée — vos données sont enregistrées au fil de la saisie.</p>
    </form>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/client/company/company-wizard.blade.php ENDPATH**/ ?>