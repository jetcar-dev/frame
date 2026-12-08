@aware(['as' => 'div', 'href' => null])
@php($element = $as === 'button' || $href !== null ? 'span' : 'div')
<{{ $element }} {{ $attributes->class('jds-item-card__action')->merge(['data-slot' => 'item-card-action']) }}>{{ $slot }}</{{ $element }}>
