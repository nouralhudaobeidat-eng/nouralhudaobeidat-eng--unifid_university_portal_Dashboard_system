<?php if (isset($component)) { $__componentOriginal81a506f898233b9e7d58286e6bea3c18 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81a506f898233b9e7d58286e6bea3c18 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app','data' => ['title' => __('My Profile')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('My Profile'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-100"><?php echo e(__('My Profile')); ?></h1>
            <p class="mt-1 text-neutral-500 dark:text-neutral-400"><?php echo e(__('View and manage your profile information')); ?></p>
        </div>
        <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['href' => route('profile.edit'),'variant' => 'primary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('profile.edit')),'variant' => 'primary']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <?php echo e(__('Edit Profile')); ?>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580)): ?>
<?php $attributes = $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580; ?>
<?php unset($__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc04b147acd0e65cc1a77f86fb0e81580)): ?>
<?php $component = $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580; ?>
<?php unset($__componentOriginalc04b147acd0e65cc1a77f86fb0e81580); ?>
<?php endif; ?>
    </div>

    <!-- Success Message -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800 dark:bg-green-900/20 dark:text-green-200">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid gap-6 lg:grid-cols-4">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="p-6 text-center">
                    <div class="mb-4 inline-flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-purple-600 text-4xl font-bold text-white shadow-lg">
                        <?php echo e(strtoupper(substr($user->profile?->first_name ?? $user->name, 0, 1))); ?>

                    </div>
                    <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->full_name ?? $user->name); ?></h3>
                    <p class="mb-4 text-neutral-500 dark:text-neutral-400"><?php echo e($user->email); ?></p>
                    <div class="flex flex-wrap justify-center gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($role->name == 'admin'): ?>
                                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-800 dark:bg-red-900 dark:text-red-200">
                                    <?php echo e(ucfirst($role->name)); ?>

                                </span>
                            <?php elseif($role->name == 'teacher'): ?>
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    <?php echo e(ucfirst($role->name)); ?>

                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200">
                                    <?php echo e(ucfirst($role->name)); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                    <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e(__('Account Info')); ?></h2>
                </div>
                <div class="p-6">
                    <dl class="space-y-4">
                        <div class="flex justify-between">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('User ID')); ?></dt>
                            <dd class="font-mono font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->display_id ?? $user->user_id); ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Email')); ?></dt>
                            <dd class="text-neutral-900 dark:text-neutral-100"><?php echo e($user->email); ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Status')); ?></dt>
                            <dd>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->email_verified_at): ?>
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200">
                                        <?php echo e(__('Verified')); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        <?php echo e(__('Pending')); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Joined')); ?></dt>
                            <dd class="text-neutral-900 dark:text-neutral-100"><?php echo e($user->created_at->format('M d, Y')); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Personal Info -->
            <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                    <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e(__('Personal Information')); ?></h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('First Name')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->first_name ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Second Name')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->second_name ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Third Name')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->third_name ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Last Name')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->last_name ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Nationality')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->nationality ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Phone')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->phone ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Personal Email')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->personal_email ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Gender')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile?->gender): ?>
                                    <?php echo e(__($user->profile->gender)); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Date of Birth')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->date_of_birth?->format('M d, Y') ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Blood Type')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->blood_type ?? '-'); ?></dd>
                        </div>
                        <div class="col-span-2 py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Address')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile?->full_address): ?>
                                    <?php echo e($user->profile->full_address); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                    <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e(__('Emergency Contact Information')); ?></h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Emergency Contact Name')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->emergency_contact_name ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Relationship')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->emergency_contact_relationship ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Emergency Phone')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->emergency_phone ?? '-'); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Social Links -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile?->social_links && count($user->profile->social_links) > 0): ?>
            <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                    <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e(__('Social Links')); ?></h2>
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile->hasSocialLink('facebook')): ?>
                            <a href="<?php echo e($user->profile->getSocialLink('facebook')); ?>" target="_blank" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                Facebook
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile->hasSocialLink('twitter')): ?>
                            <a href="<?php echo e($user->profile->getSocialLink('twitter')); ?>" target="_blank" class="inline-flex items-center rounded-lg bg-sky-500 px-4 py-2 text-white hover:bg-sky-600">
                                <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                Twitter
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile->hasSocialLink('linkedin')): ?>
                            <a href="<?php echo e($user->profile->getSocialLink('linkedin')); ?>" target="_blank" class="inline-flex items-center rounded-lg bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">
                                <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                LinkedIn
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profile->hasSocialLink('instagram')): ?>
                            <a href="<?php echo e($user->profile->getSocialLink('instagram')); ?>" target="_blank" class="inline-flex items-center rounded-lg bg-pink-600 px-4 py-2 text-white hover:bg-pink-700">
                                <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                Instagram
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Teacher-specific Info -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->isTeacher()): ?>
            <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                    <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e(__('Teacher Information')); ?></h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Department')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->department?->name ?? '-'); ?></dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="text-neutral-500 dark:text-neutral-400"><?php echo e(__('Years of Experience')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->years_of_experience ?? '-'); ?></dd>
                        </div>
                        <div class="col-span-2 py-2 border-b border-neutral-100 dark:border-neutral-700">
                            <dt class="mb-2 text-neutral-500 dark:text-neutral-400"><?php echo e(__('Bio')); ?></dt>
                            <dd class="font-medium text-neutral-900 dark:text-neutral-100"><?php echo e($user->profile?->bio ?? '-'); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $attributes = $__attributesOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $component = $__componentOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__componentOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?>
<?php /**PATH C:\Users\User\Desktop\New folder\noor-alhuda-lms\resources\views/pages/profile/show.blade.php ENDPATH**/ ?>