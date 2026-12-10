@props(['cardKey'])
<li {{ $attributes->class('jds-kanban__card')->merge(['data-slot' => 'kanban-card', 'data-card-key' => (string) $cardKey]) }}>
    <div class="jds-kanban__card-content" data-slot="kanban-card-content">{{ $slot }}</div>
</li>
