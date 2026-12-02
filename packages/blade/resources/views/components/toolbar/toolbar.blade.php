<div {{ $attributes->class([
    'jds-toolbar',
    'jds-toolbar--'.$orientation,
    'jds-toolbar--attached' => $isAttached,
])->merge([
    'role' => 'toolbar',
    'aria-orientation' => $orientation,
    'data-slot' => 'toolbar',
    'data-orientation' => $orientation,
]) }}>{{ $slot }}</div>
