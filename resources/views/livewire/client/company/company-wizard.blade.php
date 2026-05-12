<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Profil entreprise</h1>
        <span class="text-sm text-gray-500">Étape {{ $step }} / {{ $totalSteps }}</span>
    </div>

    <div class="mb-6 flex h-2 overflow-hidden rounded-full bg-gray-200">
        <div class="bg-brand-600 transition-all" style="width: {{ ($step / $totalSteps) * 100 }}%"></div>
    </div>

    {{-- Bandeau d'erreurs visible quel que soit le step. Crucial pour comprendre pourquoi
         "rien ne se passe" quand l'utilisateur clique sur Enregistrer. --}}
    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-4">
            <p class="font-medium text-red-800">Merci de corriger les erreurs suivantes :</p>
            <ul class="mt-2 list-disc pl-5 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="save" class="card p-6 space-y-6">
        @if ($step === 1)
            <h2 class="text-lg font-semibold">Section 1 — Informations entreprise</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Nom de l'entreprise *</label>
                    <input wire:model.live.debounce.500ms="legal_name" class="form-input">
                    @error('legal_name') <p class="form-error">{{ $message }}</p> @enderror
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
                    <label class="form-label">SIRET * (14 chiffres)</label>
                    <input wire:model.live.debounce.500ms="siret" class="form-input" maxlength="14" placeholder="12345678901234">
                    @error('siret') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="form-label">Adresse du siège *</label>
                <textarea wire:model.live.debounce.500ms="hq_address" class="form-input" rows="2"></textarea>
                @error('hq_address') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Adresse de facturation (si différente)</label>
                <textarea wire:model.live.debounce.500ms="billing_address" class="form-input" rows="2"></textarea>
            </div>

            <fieldset class="rounded border border-gray-200 p-4">
                <legend class="text-sm font-medium">Contact commercial * (3 champs obligatoires)</legend>
                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <input wire:model.live.debounce.500ms="commercial_contact.name" class="form-input" placeholder="Nom prénom *">
                        @error('commercial_contact.name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input wire:model.live.debounce.500ms="commercial_contact.email" type="email" class="form-input" placeholder="E-mail *">
                        @error('commercial_contact.email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input wire:model.live.debounce.500ms="commercial_contact.phone" class="form-input" placeholder="Téléphone *">
                        @error('commercial_contact.phone') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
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

            @if($billing_frequency === 'other')
                <div>
                    <label class="form-label">Précisez la fréquence</label>
                    <input wire:model.live.debounce.500ms="billing_frequency_other" class="form-input">
                </div>
            @endif
        @endif

        @if ($step === 2)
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
                    @error('director_first_name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Nom *</label>
                    <input wire:model.live.debounce.500ms="director_last_name" class="form-input">
                    @error('director_last_name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Date de naissance *</label>
                    <input wire:model.live="birth_date" type="date" class="form-input">
                    @error('birth_date') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">E-mail *</label>
                    <input wire:model.live.debounce.500ms="director_email" type="email" class="form-input">
                    @error('director_email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Téléphone fixe</label>
                    <input wire:model.live.debounce.500ms="phone_landline" class="form-input">
                </div>
                <div>
                    <label class="form-label">Téléphone mobile *</label>
                    <input wire:model.live.debounce.500ms="phone_mobile" class="form-input">
                    @error('phone_mobile') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        @endif

        <div class="flex items-center justify-between pt-4 border-t">
            @if($step > 1)
                <button type="button" wire:click="previousStep" class="btn-secondary">← Précédent</button>
            @else
                <span></span>
            @endif

            @if($step < $totalSteps)
                <button type="button" wire:click="nextStep" class="btn-primary">Suivant →</button>
            @else
                <button type="submit" class="btn-primary">Enregistrer</button>
            @endif
        </div>

        <p class="text-xs text-gray-400">Les champs marqués d'une étoile (*) sont obligatoires.</p>
    </form>
</div>
