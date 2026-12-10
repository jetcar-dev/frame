@props(['columnKey'])
<section {{ $attributes->class('jds-kanban__column')->merge(['data-slot' => 'kanban-column', 'data-column-key' => (string) $columnKey]) }}>{{ $slot }}</section>
