@props(['variant' => 'default', 'as' => 'div', 'href' => null, 'title' => null, 'description' => null, 'iconName' => null, 'feedback' => 'highlight'])

@php
    $variant = in_array($variant, ['default', 'secondary', 'tertiary', 'outline', 'transparent'], true) ? $variant : 'default';
    $element = $href !== null ? 'a' : (in_array($as, ['div', 'li', 'article', 'button'], true) ? $as : 'div');
    $pressable = $element === 'button' || $element === 'a';
    $feedback = in_array($feedback, ['highlight', 'ripple', 'none'], true) ? $feedback : 'highlight';
    $hasIcon = isset($icon) && $icon->isNotEmpty();
    $hasAction = isset($action) && $action->isNotEmpty();
    $hasText = filled($title) || filled($description);
    $simple = $hasText || $hasIcon || filled($iconName) || $hasAction;
@endphp
<{{ $element }} {{ $attributes->class(['jds-item-card', 'jds-item-card--'.$variant, 'jds-item-card--pressable' => $pressable])->merge([
    'data-slot' => 'item-card',
    'href' => $href,
    'type' => $element === 'button' ? 'button' : null,
    'data-item-card-feedback' => $pressable ? $feedback : null,
]) }}>
    @if ($simple)
        @if ($hasIcon)
            <x-jds::item-card.icon :attributes="$icon->attributes">{{ $icon }}</x-jds::item-card.icon>
        @elseif (filled($iconName))
            <x-jds::item-card.icon :name="$iconName" />
        @endif
        @if ($hasText)
            <x-jds::item-card.content>
                @if (filled($title))<x-jds::item-card.title>{{ $title }}</x-jds::item-card.title>@endif
                @if (filled($description))<x-jds::item-card.description>{{ $description }}</x-jds::item-card.description>@endif
                {{ $slot }}
            </x-jds::item-card.content>
        @else
            {{ $slot }}
        @endif
        @if ($hasAction)
            <x-jds::item-card.action :attributes="$action->attributes">{{ $action }}</x-jds::item-card.action>
        @endif
    @else
        {{ $slot }}
    @endif
</{{ $element }}>
