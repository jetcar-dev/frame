@props(['active' => false, 'level' => 1, 'target' => null])
<span {{ $attributes->class('jds-floating-toc__bar')->style(['--jds-floating-toc-level: '.max(1, (int) $level)])->merge([
    'data-slot' => 'floating-toc-bar', 'data-active' => $active ? 'true' : null,
    'data-target' => $target, 'aria-hidden' => 'true',
]) }}></span>
