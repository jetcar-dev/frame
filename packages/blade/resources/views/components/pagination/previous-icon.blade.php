<span {{ $attributes->merge(['data-slot' => 'pagination-previous-icon', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        <svg aria-hidden="true" role="presentation" width="16" height="16" viewBox="0 0 16 16" fill="none"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M10.53 2.97a.75.75 0 0 1 0 1.06L6.56 8l3.97 3.97a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 0 1 1.06 0"/></svg>
    @else
        {{ $slot }}
    @endif
</span>
