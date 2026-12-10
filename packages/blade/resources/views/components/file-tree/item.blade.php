@props(['title', 'itemKey' => null, 'expanded' => false, 'disabled' => false, 'folder' => false])

@php
    $rowId = $attributes->get('id') ?? 'jds-file-tree-'.\Illuminate\Support\Str::uuid();
    $key = $itemKey ?? $rowId;
    $hasChildren = $slot->hasActualContent();
    $expanded = $hasChildren && ($expanded === '' || filter_var($expanded, FILTER_VALIDATE_BOOLEAN));
    $disabled = $disabled === '' || filter_var($disabled, FILTER_VALIDATE_BOOLEAN);
    $folder = $hasChildren || $folder === '' || filter_var($folder, FILTER_VALIDATE_BOOLEAN);
@endphp

<div role="presentation" data-slot="file-tree-node" class="jds-file-tree__node">
    <div {{ $attributes->class('jds-file-tree__item')->merge([
        'id' => $rowId,
        'role' => 'row',
        'tabindex' => '-1',
        'aria-labelledby' => $attributes->has('aria-label') ? null : $rowId.'-label',
        'aria-expanded' => $hasChildren ? ($expanded ? 'true' : 'false') : null,
        'aria-disabled' => $disabled ? 'true' : null,
        'data-slot' => 'file-tree-item',
        'data-key' => (string) $key,
        'data-expanded' => $expanded ? 'true' : null,
        'data-disabled' => $disabled ? 'true' : null,
        'data-folder' => $folder ? 'true' : null,
    ]) }}>
        <div role="gridcell" data-slot="file-tree-item-content" class="jds-file-tree__item-content">
            <span class="jds-file-tree__guide-line" aria-hidden="true"></span>
            <span data-slot="file-tree-drag-handle" class="jds-file-tree__drag-handle" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="5" r="1.5"/><circle cx="15" cy="5" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="9" cy="19" r="1.5"/><circle cx="15" cy="19" r="1.5"/></svg>
            </span>
            <div data-slot="file-tree-checkbox" class="jds-file-tree__checkbox" aria-hidden="true">
                <x-jds::checkbox tabindex="-1" />
            </div>
            <button type="button" tabindex="-1" aria-label="하위 항목" aria-controls="{{ $rowId }}-children"
                data-slot="file-tree-chevron" class="jds-file-tree__chevron" @disabled($disabled) @if (! $hasChildren) hidden @endif>
                {{ $indicator ?? '' }}
                @unless (isset($indicator))
                    <svg class="jds-file-tree__indicator" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                @endunless
            </button>
            <span data-slot="file-tree-icon" class="jds-file-tree__icon" aria-hidden="true">{{ $icon ?? '' }}</span>
            <span id="{{ $rowId }}-label" data-slot="file-tree-label" class="jds-file-tree__label">{{ $title }}</span>
            @isset($trailing)
                <span class="jds-file-tree__trailing">{{ $trailing }}</span>
            @endisset
        </div>
    </div>
    <div id="{{ $rowId }}-children" data-slot="file-tree-children" class="jds-file-tree__children" role="presentation" @if (! $expanded) hidden inert @endif>{{ $slot }}</div>
</div>
