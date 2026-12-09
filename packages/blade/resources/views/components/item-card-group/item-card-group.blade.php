@props(['layout' => 'list', 'variant' => 'default', 'columns' => 2, 'title' => null, 'description' => null])
@php
    if (! in_array($layout, ['list', 'grid'], true)) {
        throw new InvalidArgumentException('Invalid Frame item-card-group layout: '.$layout);
    }
    if (! in_array($variant, ['default', 'secondary', 'tertiary', 'outline', 'transparent'], true)) {
        throw new InvalidArgumentException('Invalid Frame item-card-group variant: '.$variant);
    }
    if (! in_array($columns, [2, 3, '2', '3'], true)) {
        throw new InvalidArgumentException('Frame item-card-group columns must be 2 or 3.');
    }
@endphp
<div {{ $attributes->class(['jds-item-card-group', 'jds-item-card-group--'.$layout, 'jds-item-card-group--'.$variant])
    ->style(['--item-card-group-columns: '.$columns => $layout === 'grid'])
    ->merge(['data-slot' => 'item-card-group', 'role' => 'group']) }}>
    @if (filled($title) || filled($description))
        <x-jds::item-card-group.header>
            @if (filled($title))<x-jds::item-card-group.title>{{ $title }}</x-jds::item-card-group.title>@endif
            @if (filled($description))<x-jds::item-card-group.description>{{ $description }}</x-jds::item-card-group.description>@endif
        </x-jds::item-card-group.header>
    @endif
    {{ $slot }}
</div>
