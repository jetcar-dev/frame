<{{ $elementType }} {{ $attributes->class($classes())->merge([
    'data-slot' => 'card',
    'data-surface-variant' => in_array($variant, ['transparent', 'outline'], true) ? null : $variant,
]) }}>
    {{ $slot }}
</{{ $elementType }}>
