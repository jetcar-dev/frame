@props(['orientation' => 'horizontal', 'autoSaveId' => null])
@php($orientation = $orientation === 'vertical' ? 'vertical' : 'horizontal')
<div {{ $attributes->class(['jds-resizable', 'jds-resizable--'.$orientation])->merge([
    'data-slot' => 'resizable', 'data-orientation' => $orientation, 'data-auto-save-id' => $autoSaveId,
]) }}>{{ $slot }}</div>
