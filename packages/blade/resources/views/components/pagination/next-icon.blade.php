<span {{ $attributes->merge(['data-slot' => 'pagination-next-icon', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        <svg aria-hidden="true" role="presentation" width="16" height="16" viewBox="0 0 16 16" fill="none"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5.47 2.97a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06L9.44 8 5.47 4.03a.75.75 0 0 1 0-1.06Z"/></svg>
    @else
        {{ $slot }}
    @endif
</span>
