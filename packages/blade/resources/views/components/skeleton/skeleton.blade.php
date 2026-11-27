<div {{ $attributes->class(['jds-skeleton', 'jds-skeleton--'.($animationType ?? 'shimmer')])->merge([
    'data-slot' => 'skeleton',
    'data-jds-skeleton-auto' => $animationType === null ? '' : null,
    'aria-hidden' => 'true',
]) }}>{{ $slot }}</div>
