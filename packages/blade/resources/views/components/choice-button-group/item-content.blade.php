@aware(['jdsChoiceButtonGroup' => null])
@php($block = ($jdsChoiceButtonGroup?->__invoke() ?? throw new \LogicException('Use item content inside a choice button group.'))->type.'-button-group')

<span {{ $attributes->class('jds-'.$block.'__item-content')->merge(['data-slot' => $block.'-item-content']) }}>{{ $slot }}</span>
