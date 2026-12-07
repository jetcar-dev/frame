@php($shadow = $shadowAttributes())

<div {{ $attributes->except(array_keys($shadow))->class([
    'jds-scroll-shadow',
    "jds-scroll-shadow--{$orientation}",
    "jds-scroll-shadow--{$variant}",
    'jds-scroll-shadow--hide-scrollbar' => $hideScrollBar,
])->merge($shadow + ['style' => "--scroll-shadow-size: {$size}px; --scroll-shadow-offset: {$offset}px;"]) }}>
    {{ $slot }}
</div>
