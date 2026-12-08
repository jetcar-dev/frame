@aware(['as' => 'div', 'href' => null])
@props(['name' => null])
@php($element = $as === 'button' || $href !== null ? 'span' : 'div')
<{{ $element }} {{ $attributes->class('jds-item-card__icon')->merge(['data-slot' => 'item-card-icon']) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif (filled($name))
        <x-jds::item-card.glyph :name="$name" />
    @endif
</{{ $element }}>
