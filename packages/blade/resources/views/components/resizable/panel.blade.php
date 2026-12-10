@props([
    'defaultSize' => null, 'minSize' => null, 'maxSize' => null, 'collapsible' => false,
    'collapsedSize' => null, 'groupResizeBehavior' => 'preserve-relative-size',
])
@php
    $size = is_scalar($defaultSize) ? (string) $defaultSize : '';
    $initial = preg_match('/^\d+(?:\.\d+)?(?:%|px|rem|em|dvw|dvh|vw|vh)?$/D', $size)
        ? (is_numeric($size) ? 'flex: '.$size.' 1 0px;' : 'flex: 0 0 '.$size.';') : null;
@endphp
<div {{ ($initial ? $attributes->style($initial) : $attributes)->class('jds-resizable__panel')->merge([
    'id' => 'jds-resizable-panel-'.\Illuminate\Support\Str::uuid(), 'data-slot' => 'resizable-panel',
    'data-default-size' => $defaultSize, 'data-min-size' => $minSize, 'data-max-size' => $maxSize,
    'data-collapsible' => $collapsible ? 'true' : null, 'data-collapsed-size' => $collapsedSize,
    'data-group-resize-behavior' => $groupResizeBehavior,
]) }}>{{ $slot }}</div>
