<div {{ $attributes->class('jds-table__sortable-column-header')->merge(['data-slot' => 'table-sortable-column-header']) }}>
    {{ $slot }}
    <span class="jds-table__sortable-column-indicator" data-slot="table-sortable-column-indicator" aria-hidden="true">
        @if (isset($indicator))
            {{ $indicator }}
        @else
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none">
                <path d="M4 10l4-4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        @endif
    </span>
</div>
