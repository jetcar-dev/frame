<button {{ $jdsNumberField()->buttonAttributes($attributes, $direction, $disabled) }}>
    @if ($slot->isEmpty())
        <svg aria-hidden="true" role="presentation" fill="none" width="16" height="16" viewBox="0 0 16 16" data-slot="number-field-{{ $direction }}-button-icon">
            @if ($direction === 'increment')
                <path fill="currentColor" fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" clip-rule="evenodd" />
            @else
                <path fill="currentColor" fill-rule="evenodd" d="M1.75 8a.75.75 0 0 1 .75-.75h11a.75.75 0 0 1 0 1.5h-11A.75.75 0 0 1 1.75 8" clip-rule="evenodd" />
            @endif
        </svg>
    @else
        {{ $slot }}
    @endif
</button>
