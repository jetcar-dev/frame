@aware(['as' => 'div', 'href' => null])
@php($element = $as === 'button' || $href !== null ? 'span' : 'div')
<{{ $element }} {{ $attributes->class('jds-item-card__content')->merge(['data-slot' => 'item-card-content']) }}>{{ $slot }}</{{ $element }}>
