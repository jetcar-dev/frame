@aware(['jdsSelect' => null])
<x-jds::close-button {{ $attributes->except('disabled')->class('jds-search-field__clear-button')->merge([
    'data-slot' => 'search-field-clear-button', 'slot' => 'clear',
    'aria-label' => $attributes->has('aria-labelledby') ? null : 'Clear search',
    'tabindex' => '-1', 'aria-hidden' => 'true', 'disabled' => true,
    'data-jds-search-clear-disabled' => !$jdsSelect && $attributes->get('disabled') ? '' : null,
]) }}>{{ $slot }}</x-jds::close-button>
