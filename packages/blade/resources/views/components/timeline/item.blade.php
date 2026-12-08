@aware(['itemAlign' => 'start'])
@props(['status' => 'default', 'align' => null, 'side' => null])
@php
    $align = ($align ?? $itemAlign) === 'center' ? 'center' : 'start';
    $status = in_array($status, ['default', 'current', 'success', 'warning', 'danger', 'muted'], true) ? $status : 'default';
@endphp
<li {{ $attributes->class(['jds-timeline__item', 'jds-timeline__item--align-'.$align])->merge([
    'data-slot' => 'timeline-item', 'data-status' => $status, 'data-align' => $align,
    'data-side' => in_array($side, ['start', 'end'], true) ? $side : null,
    'aria-current' => $status === 'current' ? 'true' : null,
]) }}>{{ $slot }}</li>
