<span {{ $attributes->class([
    'jds-avatar',
    "jds-avatar--{$size}",
    'jds-avatar--soft' => $variant === 'soft',
])->merge(['data-slot' => 'avatar']) }}>{{ $slot }}</span>
