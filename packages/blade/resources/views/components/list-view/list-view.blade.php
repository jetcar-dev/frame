<div {{ $attributes->class(['jds-list-view', 'jds-list-view--'.$variant])->merge([
    'data-slot' => 'list-view',
    'role' => 'grid',
    'tabindex' => '0',
    'aria-multiselectable' => $selectionMode !== 'none' ? ($selectionMode === 'multiple' ? 'true' : 'false') : null,
    'data-selection-mode' => $selectionMode,
    'data-selection-behavior' => $selectionBehavior,
]) }}>
    {{ $slot }}
    @isset($empty)
        <div role="row" data-slot="list-view-empty" class="jds-list-view__empty">
            <div role="gridcell">{{ $empty }}</div>
        </div>
    @endisset
</div>
