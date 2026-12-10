@aware(['jdsChoiceButtonGroup' => null])
@php
    $type = ($jdsChoiceButtonGroup?->__invoke() ?? throw new \LogicException('Use an indicator inside a choice button group.'))->type;
    $block = $type.'-button-group';
@endphp

<span {{ $attributes->class(['jds-'.$block.'__indicator', 'jds-'.$block.'__indicator--custom' => $slot->isNotEmpty()])->merge(['data-slot' => $block.'-indicator', 'data-custom' => $slot->isNotEmpty() ? 'true' : null, 'aria-hidden' => 'true']) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($type === 'checkbox')
        <x-jds::checkbox.control><x-jds::checkbox.indicator /></x-jds::checkbox.control>
    @else
        <x-jds::radio.control><x-jds::radio.indicator /></x-jds::radio.control>
    @endif
</span>
