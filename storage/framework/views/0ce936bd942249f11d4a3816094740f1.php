<?php $__env->startSection('title', 'Connexion'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="mb-6 text-xl font-semibold text-gray-900">Se connecter</h1>

<form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
    <?php echo csrf_field(); ?>
    <div>
        <label for="email" class="form-label">Adresse e-mail</label>
        <input id="email" name="email" type="email" autofocus required value="<?php echo e(old('email')); ?>" class="form-input">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div>
        <label for="password" class="form-label">Mot de passe</label>
        <input id="password" name="password" type="password" required class="form-input">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="flex items-center justify-between text-sm">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-600 focus:ring-brand-600">
            <span>Se souvenir de moi</span>
        </label>
        <a href="<?php echo e(route('password.request')); ?>" class="text-brand-600 hover:underline">Mot de passe oublié ?</a>
    </div>

    <button type="submit" class="btn-primary w-full">Se connecter</button>
</form>

<div class="my-6 flex items-center gap-3">
    <div class="h-px flex-1 bg-gray-200"></div>
    <span class="text-xs text-gray-500">ou</span>
    <div class="h-px flex-1 bg-gray-200"></div>
</div>

<a href="<?php echo e(route('auth.google')); ?>" class="btn-secondary w-full">
    <svg class="mr-2 h-4 w-4" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5h-1.9V20H24v8h11.3c-1.6 4.7-6 8-11.3 8-6.6 0-12-5.4-12-12s5.4-12 12-12c3 0 5.7 1.1 7.8 3l5.7-5.7C33.6 6.3 29.1 4.5 24 4.5 13.2 4.5 4.5 13.2 4.5 24S13.2 43.5 24 43.5 43.5 34.8 43.5 24c0-1.2-.1-2.4-.3-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.6 16 18.9 13 24 13c3 0 5.7 1.1 7.8 3l5.7-5.7C33.6 7.3 29.1 5.5 24 5.5c-7.4 0-13.7 4-17 9.7z"/><path fill="#4CAF50" d="M24 43.5c5 0 9.6-1.7 13.1-4.6l-6-5c-2 1.4-4.6 2.3-7.1 2.3-5.2 0-9.7-3.4-11.3-8L6 33.4c3.2 5.7 9.5 10.1 18 10.1z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.7 2.1-2 4-3.6 5.5l6 5c4-3.6 6.4-9.1 6.4-15.5 0-1.2-.1-2.4-.3-3.5z"/></svg>
    Se connecter avec Google
</a>

<p class="mt-6 text-center text-sm text-gray-600">
    Pas encore de compte ?
    <a href="<?php echo e(route('register')); ?>" class="font-medium text-brand-600 hover:underline">S'inscrire</a>
</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/auth/login.blade.php ENDPATH**/ ?>