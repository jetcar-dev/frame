@props(['variant' => 'default'])
@php
    $variant = in_array($variant, ['default', 'accent', 'success', 'warning', 'danger'], true) ? $variant : 'default';
@endphp
<div {{ $attributes->class(['jds-toast', 'jds-toast--'.$variant])->merge(['data-slot' => 'toast', 'role' => 'group', 'tabindex' => '-1']) }}>
    {{ $slot }}
</div>
