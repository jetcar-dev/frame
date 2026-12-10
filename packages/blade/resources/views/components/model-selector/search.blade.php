@aware(['jdsModelSelector' => null])
@props(['autoFocus' => true, 'placeholder' => null])
@php
    $selector = $jdsModelSelector();
    $placeholder ??= $selector->copy['searchPlaceholder'];
@endphp

<div class="jds-model-selector__search" data-slot="model-selector-search">
    <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="7" cy="7" r="4.5"/><path d="m10.5 10.5 3 3" stroke-linecap="round"/>
    </svg>
    <input {{ $attributes->merge([
        'type' => 'search',
        'role' => 'combobox',
        'aria-label' => $placeholder,
        'aria-autocomplete' => 'list',
        'aria-expanded' => 'false',
        'data-model-search-input' => 'true',
        'autocomplete' => 'off',
        'placeholder' => $placeholder,
        'autofocus' => $autoFocus,
    ]) }}>
    <button type="button" data-model-search-clear aria-label="검색어 지우기" hidden tabindex="-1">
        <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
            <path d="m5 5 6 6m0-6-6 6"/>
        </svg>
    </button>
</div>
