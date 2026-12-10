@props([
    'size' => 'md', 'selectionMode' => 'none', 'showGuideLines' => true,
    'defaultExpandedKeys' => [], 'defaultSelectedKeys' => [], 'reduceMotion' => false,
    'draggable' => false, 'emptyText' => '표시할 파일이 없습니다.',
])

@php
    $size = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md';
    $selectionMode = in_array($selectionMode, ['single', 'multiple'], true) ? $selectionMode : 'none';
    $guideLines = $showGuideLines === 'hover' ? 'hover' : (($showGuideLines === '' || filter_var($showGuideLines, FILTER_VALIDATE_BOOLEAN)) ? 'always' : 'none');
    $draggable = $draggable === '' || filter_var($draggable, FILTER_VALIDATE_BOOLEAN);
    $reduceMotion = $reduceMotion === '' || filter_var($reduceMotion, FILTER_VALIDATE_BOOLEAN);
@endphp

<div {{ $attributes->class(['jds-file-tree', 'jds-file-tree--'.$size])->merge([
    'role' => 'treegrid',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '파일 탐색기',
    'aria-multiselectable' => $selectionMode === 'multiple' ? 'true' : null,
    'aria-colcount' => '1',
    'tabindex' => '0',
    'data-slot' => 'file-tree',
    'data-selection-mode' => $selectionMode,
    'data-guide-lines' => $guideLines,
    'data-default-expanded-keys' => json_encode($defaultExpandedKeys === 'all' ? 'all' : array_values((array) $defaultExpandedKeys), JSON_INVALID_UTF8_SUBSTITUTE),
    'data-default-selected-keys' => json_encode(array_values((array) $defaultSelectedKeys), JSON_INVALID_UTF8_SUBSTITUTE),
    'data-reduce-motion' => $reduceMotion ? 'true' : null,
    'data-draggable' => $draggable ? 'true' : null,
]) }}>
    {{ $slot }}
    <div data-slot="file-tree-empty" class="jds-file-tree__empty" role="row" @if ($slot->hasActualContent()) hidden @endif>
        <div role="gridcell">{{ $empty ?? $emptyText }}</div>
    </div>
    @if ($draggable)
        <div role="row" class="jds-file-tree__announcer"><div role="gridcell" aria-live="polite" data-slot="file-tree-announcer"></div></div>
    @endif
</div>
