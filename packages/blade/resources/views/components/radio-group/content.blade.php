@aware(['jdsRadioGroup' => null, 'jdsRadio' => null])
@php
    $group = $jdsRadioGroup?->__invoke() ?? throw new \LogicException('Use Radio.Content inside RadioGroup.');
    $radio = $jdsRadio?->__invoke() ?? throw new \LogicException('Use Radio.Content inside Radio.');
@endphp
<label {{ $attributes->class('jds-radio__content')->merge(['data-slot' => 'radio-content'] + $radio->stateAttributes($group)) }}>
    <input {{ $radio->inputAttributes($group) }}>
    {{ $slot }}
</label>
