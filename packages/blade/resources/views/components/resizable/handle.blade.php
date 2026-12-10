@props(['type' => 'line', 'variant' => 'primary', 'withIndicator' => false, 'disabled' => false])
@php
    $type = in_array($type, ['line', 'drag', 'pill', 'handle'], true) ? $type : 'line';
    $variant = in_array($variant, ['primary', 'secondary', 'tertiary'], true) ? $variant : 'primary';
@endphp
<div {{ $attributes->class(['jds-resizable__handle', 'jds-resizable__handle--'.$type, 'jds-resizable__handle--'.$variant])->merge([
    'data-slot' => 'resizable-handle', 'role' => 'separator', 'aria-label' => '패널 크기 조절',
    'tabindex' => $disabled ? '-1' : '0', 'aria-disabled' => $disabled ? 'true' : null,
]) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($withIndicator || $type !== 'line')
        <x-jds::resizable.indicator :type="$type === 'drag' ? 'drag' : 'pill'" />
    @endif
</div>
