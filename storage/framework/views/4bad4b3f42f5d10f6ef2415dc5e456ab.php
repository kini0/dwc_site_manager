<nav class="bg-white shadow-sm" x-data="{ open: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2 text-lg font-semibold text-brand-700">
                    <span class="inline-block h-8 w-8 rounded bg-brand-500"></span>
                    <?php echo e(config('app.name')); ?>

                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <div class="hidden sm:ml-8 sm:flex sm:space-x-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->isClient()): ?>
                        <a href="<?php echo e(route('client.dashboard')); ?>" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Tableau de bord</a>
                        <a href="<?php echo e(route('client.projects.index')); ?>" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Mes projets</a>
                        <a href="<?php echo e(route('client.company.edit')); ?>" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Mon entreprise</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->isDwc()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Admin</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="flex items-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <div class="relative" x-data="{ menu: false }">
                        <button @click="menu = !menu" class="flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-sm hover:bg-gray-200">
                            <span class="font-medium"><?php echo e(auth()->user()->full_name); ?></span>
                            <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                        </button>
                        <div x-show="menu" @click.away="menu = false" class="absolute right-0 mt-2 w-48 rounded-md bg-white py-1 shadow ring-1 ring-gray-200" x-cloak>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Mon profil</a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50">Se déconnecter</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-sm text-gray-700 hover:text-brand-700">Connexion</a>
                    <a href="<?php echo e(route('register')); ?>" class="ml-4 btn-primary">Créer un compte</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\Gestion-Site-Dijon\resources\views/partials/navbar.blade.php ENDPATH**/ ?>