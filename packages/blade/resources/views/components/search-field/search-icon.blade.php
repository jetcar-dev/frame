@php($attributes = $attributes->class('jds-search-field__search-icon')->merge([
    'data-slot' => 'search-field-search-icon', 'aria-hidden' => 'true',
]))
@if ($slot->isEmpty())
    <svg {{ $attributes->merge(['viewBox' => '0 0 16 16', 'fill' => 'none', 'role' => 'presentation']) }}>
        <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M11.5 7a4.5 4.5 0 1 1-9 0a4.5 4.5 0 0 1 9 0m-.82 4.74a6 6 0 1 1 1.06-1.06l2.79 2.79a.75.75 0 1 1-1.06 1.06z" />
    </svg>
@else
    <span {{ $attributes }}>{{ $slot }}</span>
@endif
