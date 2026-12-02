@aware(['jdsTagGroup' => null])
@props(['isDisabled' => false])
@if ($jdsTagGroup()->allowsRemoving)
    <x-jds::close-button :is-disabled="$isDisabled" :attributes="$attributes->class('jds-tag__remove-button')->merge([
        'data-slot' => 'tag-remove-button',
        'tabindex' => -1,
    ])">{{ $slot }}</x-jds::close-button>
@else
    <span data-slot="tag-remove-button" hidden></span>
@endif
