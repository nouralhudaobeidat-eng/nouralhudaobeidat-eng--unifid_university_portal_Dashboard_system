<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'target' => 'main-content',
    'text' => null,
    'position' => 'top-left', // top-left, top-center, top-right
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'target' => 'main-content',
    'text' => null,
    'position' => 'top-left', // top-left, top-center, top-right
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $positionClasses = [
        'top-left' => 'focus:top-4 focus:left-4',
        'top-center' => 'focus:top-4 focus:left-1/2 focus:-translate-x-1/2',
        'top-right' => 'focus:top-4 focus:right-4',
    ];
?>

<a
    href="#<?php echo e($target); ?>"
    class="sr-only focus:not-sr-only focus:absolute <?php echo e($positionClasses[$position] ?? $positionClasses['top-left']); ?> focus:z-[9999] focus:px-4 focus:py-2 focus:bg-[var(--color-accent)] focus:text-white focus:rounded-lg focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-accent)] focus:transition-all focus:duration-200"
    role="link"
    tabindex="0"
>
    <?php echo e($text ?? __('Skip to main content')); ?>

</a>
<?php /**PATH C:\Users\User\Desktop\New folder\noor-alhuda-lms\resources\views/components/skip-link.blade.php ENDPATH**/ ?>