@aware(['jdsChoiceButtonGroup' => null])
@php($block = ($jdsChoiceButtonGroup?->__invoke() ?? throw new \LogicException('Use an item icon inside a choice button group.'))->type.'-button-group')

<span {{ $attributes->class('jds-'.$block.'__item-icon')->merge(['data-slot' => $block.'-item-icon', 'aria-hidden' => 'true']) }}>{{ $slot }}</span>
