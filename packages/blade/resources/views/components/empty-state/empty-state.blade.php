@props(['size' => 'md'])
<div {{ $attributes->class([
    'jds-empty-state',
    'jds-empty-state--'.(in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md'),
])->merge(['data-slot' => 'empty-state']) }}>{{ $slot }}</div>
