@props(['size' => 'md', 'hideScrollBar' => false, 'isScrollShadowEnabled' => true])
@php
    if (! in_array($size, ['sm', 'md', 'lg'], true)) {
        throw new \InvalidArgumentException("Invalid Frame Kanban size: {$size}.");
    }
@endphp
<div {{ $attributes->class(['jds-kanban', 'jds-kanban--'.$size])->merge(['data-slot' => 'kanban', 'role' => 'group']) }}>
    <x-jds::scroll-shadow orientation="horizontal" class="jds-kanban__viewport"
        :hide-scroll-bar="$hideScrollBar" :is-enabled="$isScrollShadowEnabled">
        <div class="jds-kanban__board" data-slot="kanban-board">{{ $slot }}</div>
    </x-jds::scroll-shadow>
    <span class="jds-kanban__status" role="status" data-kanban-status></span>
</div>
