@aware(['jdsPromptInput' => null])
@props(['variant' => 'tertiary', 'size' => null, 'isDisabled' => false, 'isIconOnly' => true, 'tooltip' => null])
@php
    $prompt = $jdsPromptInput?->__invoke();
    $ownDisabled = $isDisabled || $attributes->has('disabled');
    $size ??= $prompt?->layout === 'stacked' ? 'md' : 'sm';
    $parts = $attributes->except('disabled')->class('jds-prompt-input__action')->merge([
        'data-slot' => 'prompt-input-action',
        'data-part-disabled' => $ownDisabled ? 'true' : null,
        'aria-label' => $tooltip,
    ]);
@endphp
@if (filled($tooltip))
    <x-jds::tooltip :delay="0">
        <x-jds::button :$variant :$size :is-disabled="$ownDisabled || $prompt?->isDisabled" :is-icon-only="$isIconOnly" :attributes="$parts">{{ $slot }}</x-jds::button>
        <x-jds::tooltip.content as="span">{{ $tooltip }}</x-jds::tooltip.content>
    </x-jds::tooltip>
@else
    <x-jds::button :$variant :$size :is-disabled="$ownDisabled || $prompt?->isDisabled" :is-icon-only="$isIconOnly" :attributes="$parts">{{ $slot }}</x-jds::button>
@endif
