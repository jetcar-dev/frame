<button {{ $buttonAttributes($attributes) }}>
    @if ($slot->isEmpty())
        {{-- Default icon from HeroUI v3. Copyright 2025 NextUI Inc. Licensed under Apache-2.0. --}}
        <svg data-slot="close-button-icon" aria-hidden="true" role="presentation" width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none">
            <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M3.47 3.47a.75.75 0 0 1 1.06 0L8 6.94l3.47-3.47a.75.75 0 1 1 1.06 1.06L9.06 8l3.47 3.47a.75.75 0 1 1-1.06 1.06L8 9.06l-3.47 3.47a.75.75 0 0 1-1.06-1.06L6.94 8 3.47 4.53a.75.75 0 0 1 0-1.06Z" />
        </svg>
    @else
        {{ $slot }}
    @endif
</button>
