@props(['value', 'isDisabled' => false, 'isRequired' => false, 'isReadOnly' => false, 'checked' => false, 'isIndeterminate' => false, 'feedback' => null])
@aware(['jdsChoiceButtonGroup' => null])
@php
    $type = ($jdsChoiceButtonGroup?->__invoke() ?? throw new \LogicException('Use a choice button item inside a choice button group.'))->type;
    $block = $type.'-button-group';
    $item = $attributes->except(['class', 'style'])->merge(['data-slot' => $block.'-item']);
    $labelClass = trim('jds-'.$block.'__item '.$attributes->get('class', ''));
    $labelStyle = $attributes->get('style', '');
    $ripple = $feedback === 'ripple' ? 'ripple' : null;
@endphp

@if ($type === 'checkbox')
    <x-jds::checkbox :attributes="$item" :value="$value" :checked="$checked" :disabled="$isDisabled" :required="$isRequired" :is-read-only="$isReadOnly" :is-indeterminate="$isIndeterminate">
        <x-slot:content :class="$labelClass" :style="$labelStyle" :data-jds-choice-feedback="$ripple">{{ $slot }}</x-slot:content>
    </x-jds::checkbox>
@else
    <x-jds::radio :attributes="$item" :value="$value" :is-disabled="$isDisabled">
        <x-jds::radio.content :class="$labelClass" :style="$labelStyle" :data-jds-choice-feedback="$ripple">{{ $slot }}</x-jds::radio.content>
    </x-jds::radio>
@endif
