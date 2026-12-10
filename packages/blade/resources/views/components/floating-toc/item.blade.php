@props(['active' => false, 'level' => 1, 'href' => null, 'disabled' => false])
@php
    $itemAttributes = $attributes->class('jds-floating-toc__item')->style(['--jds-floating-toc-level: '.max(1, (int) $level)])->merge([
        'data-slot' => 'floating-toc-item', 'data-active' => $active ? 'true' : null,
    ]);
@endphp
@if ($href !== null)
    <a {{ $itemAttributes->merge([
        'href' => $disabled ? null : $href, 'aria-disabled' => $disabled ? 'true' : null,
        'aria-current' => $active ? 'location' : null,
    ]) }}>{{ $slot }}</a>
@else
    <button {{ $itemAttributes->merge(['type' => 'button', 'disabled' => (bool) $disabled]) }}>{{ $slot }}</button>
@endif
