<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Informations du projet — <?php echo e($project->name); ?></h1>
        <span class="text-sm text-gray-500">Section <?php echo e($section); ?> / <?php echo e($totalSections); ?></span>
    </div>

    <div class="mb-6 flex h-2 overflow-hidden rounded-full bg-gray-200">
        <div class="bg-brand-600" style="width: <?php echo e(($section / $totalSections) * 100); ?>%"></div>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 1): ?>
            <h2 class="text-lg font-semibold">1. Coordonnées à afficher sur le site</h2>
            <div>
                <label class="form-label">Adresse complète *</label>
                <textarea wire:model.live.debounce.500ms="display_address" rows="2" class="form-input"></textarea>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="form-label">Téléphone *</label><input wire:model.live.debounce.500ms="display_phone" class="form-input"></div>
                <div><label class="form-label">E-mail à afficher *</label><input type="email" wire:model.live.debounce.500ms="display_email" class="form-input"></div>
            </div>
            <div>
                <label class="form-label">E-mail de réception des formulaires *</label>
                <input type="email" wire:model.live.debounce.500ms="form_email" class="form-input">
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 2): ?>
            <h2 class="text-lg font-semibold">2. Activité</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="form-label">Secteur d'activité</label><input wire:model.live.debounce.500ms="business_sector" class="form-input"></div>
                <div><label class="form-label">Date de création</label><input type="date" wire:model.live="business_started_on" class="form-input"></div>
            </div>
            <div><label class="form-label">Produits / services</label><textarea wire:model.live.debounce.500ms="products_services" rows="3" class="form-input"></textarea></div>
            <div><label class="form-label">Slogan</label><input wire:model.live.debounce.500ms="slogan" class="form-input"></div>
            <div><label class="form-label">Labels & certifications</label><textarea wire:model.live.debounce.500ms="labels_certifications" rows="2" class="form-input"></textarea></div>
            <div><label class="form-label">Groupements / fédérations</label><textarea wire:model.live.debounce.500ms="affiliations" rows="2" class="form-input"></textarea></div>
            <div><label class="form-label">Partenaires à mettre en avant</label><textarea wire:model.live.debounce.500ms="partners" rows="2" class="form-input"></textarea></div>
            <div><label class="form-label">Réseau professionnel actuel</label><textarea wire:model.live.debounce.500ms="professional_network" rows="2" class="form-input"></textarea></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 3): ?>
            <h2 class="text-lg font-semibold">3. Domaine</h2>
            <label class="flex items-center gap-2">
                <input type="checkbox" wire:model.live="has_existing_site" class="rounded">
                <span class="text-sm">J'ai déjà un site existant</span>
            </label>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($has_existing_site): ?>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="form-label">URL du site actuel</label><input wire:model.live.debounce.500ms="existing_site_url" class="form-input"></div>
                    <div><label class="form-label">Nom de domaine actuel *</label><input wire:model.live.debounce.500ms="existing_domain" class="form-input"></div>
                </div>
                <div><label class="form-label">Souhait de rattachement</label><input wire:model.live.debounce.500ms="domain_attachment_wish" class="form-input"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label">Vous possédez le domaine ?</label>
                        <select wire:model.live="owns_domain" class="form-input">
                            <option value="">—</option>
                            <option value="1">Oui</option>
                            <option value="0">Non</option>
                        </select>
                    </div>
                    <div><label class="form-label">E-mail du gestionnaire</label><input type="email" wire:model.live.debounce.500ms="domain_manager_email" class="form-input"></div>
                </div>
                <div>
                    <label class="form-label">Identifiants du site actuel (chiffrés au stockage)</label>
                    <textarea wire:model.live.debounce.500ms="existing_site_credentials_encrypted" rows="2" class="form-input"></textarea>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 4): ?>
            <h2 class="text-lg font-semibold">4. Réseaux sociaux</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="form-label">Facebook</label><input wire:model.live.debounce.500ms="social_facebook" class="form-input"></div>
                <div><label class="form-label">LinkedIn</label><input wire:model.live.debounce.500ms="social_linkedin" class="form-input"></div>
                <div><label class="form-label">Instagram</label><input wire:model.live.debounce.500ms="social_instagram" class="form-input"></div>
                <div><label class="form-label">Twitter / X</label><input wire:model.live.debounce.500ms="social_twitter" class="form-input"></div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 5): ?>
            <h2 class="text-lg font-semibold">5. Design & charte graphique</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div><label class="form-label">Couleur dominante</label><input type="color" wire:model.live="color_dominant" class="h-10 w-full"></div>
                <div><label class="form-label">Couleur secondaire</label><input type="color" wire:model.live="color_secondary" class="h-10 w-full"></div>
                <div><label class="form-label">Couleur standard</label><input type="color" wire:model.live="color_standard" class="h-10 w-full"></div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="form-label">Police des titres</label><input wire:model.live.debounce.500ms="typography_titles" class="form-input"></div>
                <div><label class="form-label">Police du corps</label><input wire:model.live.debounce.500ms="typography_body" class="form-input"></div>
            </div>
            <div><label class="form-label">Style d'icônes</label><input wire:model.live.debounce.500ms="icon_style" class="form-input"></div>
            <div><label class="form-label">Points forts à mettre en avant</label><textarea wire:model.live.debounce.500ms="strong_points" rows="2" class="form-input"></textarea></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="form-label">Sites que vous aimez</label><textarea wire:model.live.debounce.500ms="liked_websites" rows="3" class="form-input"></textarea></div>
                <div><label class="form-label">Sites que vous n'aimez pas</label><textarea wire:model.live.debounce.500ms="disliked_websites" rows="3" class="form-input"></textarea></div>
            </div>
            <label class="flex items-center gap-2">
                <input type="checkbox" wire:model.live="has_google_maps" class="rounded">
                <span class="text-sm">Intégrer Google Maps sur le site</span>
            </label>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 6): ?>
            <h2 class="text-lg font-semibold">6. Mentions légales</h2>
            <div><label class="form-label">Code INSEE de la commune</label><input wire:model.live.debounce.500ms="insee_code" class="form-input"></div>
            <div>
                <label class="form-label">Mentions légales *</label>
                <select wire:model.live="legal_mentions_mode" class="form-input">
                    <option value="template">Modèle légal à compléter</option>
                    <option value="custom">Texte fourni par mes soins</option>
                </select>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_mentions_mode === 'custom'): ?>
                <div><label class="form-label">Texte des mentions légales</label><textarea wire:model.live.debounce.500ms="legal_mentions_text" rows="6" class="form-input"></textarea></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex items-center justify-between pt-4 border-t">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section > 1): ?>
                <button type="button" wire:click="previousSection" class="btn-secondary">← Précédent</button>
            <?php else: ?>
                <a href="<?php echo e(route('client.projects.show', $project)); ?>" class="btn-secondary">← Retour</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section < $totalSections): ?>
                <button type="button" wire:click="nextSection" class="btn-primary">Suivant →</button>
            <?php else: ?>
                <button type="submit" class="btn-primary">Valider et fermer</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <p class="text-xs text-gray-400">💾 Sauvegarde automatique en arrière-plan.</p>
    </form>
</div>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/livewire/client/project/project-info-form.blade.php ENDPATH**/ ?>