<button {{ $attributes->class('jds-kanban__drag-handle')->merge(['type' => 'button', 'data-slot' => 'kanban-drag-handle', 'aria-label' => '카드 이동', 'aria-pressed' => 'false']) }}>
    @if ($slot->isEmpty())
        <svg aria-hidden="true" viewBox="0 0 16 16" fill="currentColor" width="16" height="16"><circle cx="6" cy="4" r="1"/><circle cx="10" cy="4" r="1"/><circle cx="6" cy="8" r="1"/><circle cx="10" cy="8" r="1"/><circle cx="6" cy="12" r="1"/><circle cx="10" cy="12" r="1"/></svg>
    @else
        {{ $slot }}
    @endif
</button>
