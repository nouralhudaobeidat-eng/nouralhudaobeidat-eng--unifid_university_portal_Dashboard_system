<?php if (isset($component)) { $__componentOriginal81a506f898233b9e7d58286e6bea3c18 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81a506f898233b9e7d58286e6bea3c18 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app','data' => ['title' => __('GPA Reports')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('GPA Reports'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-100"><?php echo e(__('GPA Reports')); ?></h1>
        <p class="mt-1 text-neutral-500 dark:text-neutral-400"><?php echo e(__('View student GPA analytics and statistics')); ?></p>
    </div>

    <!-- Stats Cards -->
    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('Average GPA')); ?></p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-100"><?php echo e($averageGpa); ?></p>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('Total Students')); ?></p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-100"><?php echo e($gpaData->count()); ?></p>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('Honors (3.5+)')); ?></p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-100">
                        <?php echo e($gpaData->where('gpa', '>=', 3.5)->count()); ?>

                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- GPA Distribution -->
    <div class="mb-6 grid gap-4 md:grid-cols-4">
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 text-center">
            <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('4.0 - 3.5')); ?></p>
            <p class="text-xl font-bold text-green-600 dark:text-green-400">
                <?php echo e($gpaData->where('gpa', '>=', 3.5)->count()); ?>

            </p>
        </div>
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 text-center">
            <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('3.4 - 3.0')); ?></p>
            <p class="text-xl font-bold text-blue-600 dark:text-blue-400">
                <?php echo e($gpaData->whereBetween('gpa', [3.0, 3.49])->count()); ?>

            </p>
        </div>
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 text-center">
            <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('2.9 - 2.0')); ?></p>
            <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">
                <?php echo e($gpaData->whereBetween('gpa', [2.0, 2.99])->count()); ?>

            </p>
        </div>
        <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 text-center">
            <p class="text-sm text-neutral-500 dark:text-neutral-400"><?php echo e(__('Below 2.0')); ?></p>
            <p class="text-xl font-bold text-red-600 dark:text-red-400">
                <?php echo e($gpaData->where('gpa', '<', 2.0)->count()); ?>

            </p>
        </div>
    </div>

    <!-- Student GPA Table -->
    <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100"><?php echo e(__('Student GPA List')); ?></h3>
            <a href="<?php echo e(route('admin.reports.gpa.export')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                <?php echo e(__('Export')); ?>

            </a>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($gpaData->isEmpty()): ?>
            <div class="text-center py-8 text-neutral-500 dark:text-neutral-400">
                <?php echo e(__('No GPA data available')); ?>

            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-neutral-200 dark:border-neutral-700">
                            <th class="pb-3 text-start text-sm font-medium text-neutral-500 dark:text-neutral-400"><?php echo e(__('Rank')); ?></th>
                            <th class="pb-3 text-start text-sm font-medium text-neutral-500 dark:text-neutral-400"><?php echo e(__('Student')); ?></th>
                            <th class="pb-3 text-start text-sm font-medium text-neutral-500 dark:text-neutral-400"><?php echo e(__('Email')); ?></th>
                            <th class="pb-3 text-start text-sm font-medium text-neutral-500 dark:text-neutral-400"><?php echo e(__('Total Credits')); ?></th>
                            <th class="pb-3 text-start text-sm font-medium text-neutral-500 dark:text-neutral-400"><?php echo e(__('GPA')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gpaData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <tr class="border-b border-neutral-100 dark:border-neutral-800">
                                <td class="py-3 text-neutral-900 dark:text-neutral-100">
                                    #<?php echo e($index + 1); ?>

                                </td>
                                <td class="py-3 text-neutral-900 dark:text-neutral-100 font-medium">
                                    <?php echo e($data['student']->name); ?>

                                </td>
                                <td class="py-3 text-neutral-600 dark:text-neutral-400">
                                    <?php echo e($data['student']->email); ?>

                                </td>
                                <td class="py-3 text-neutral-600 dark:text-neutral-400">
                                    <?php echo e($data['total_credits']); ?>

                                </td>
                                <td class="py-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['gpa'] >= 3.5): ?>
                                        <span class="text-green-600 font-bold"><?php echo e(number_format($data['gpa'], 2)); ?></span>
                                    <?php elseif($data['gpa'] >= 3.0): ?>
                                        <span class="text-blue-600 font-bold"><?php echo e(number_format($data['gpa'], 2)); ?></span>
                                    <?php elseif($data['gpa'] >= 2.0): ?>
                                        <span class="text-yellow-600 font-bold"><?php echo e(number_format($data['gpa'], 2)); ?></span>
                                    <?php else: ?>
                                        <span class="text-red-600 font-bold"><?php echo e(number_format($data['gpa'], 2)); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\Users\User\Desktop\New folder\noor-alhuda-lms\resources\views/pages/admin/reports/gpa.blade.php ENDPATH**/ ?>