<span {{ $spinnerAttributes($attributes) }}>
    {{-- Spinner artwork from HeroUI v3. Copyright 2025 NextUI Inc. Licensed under Apache-2.0. --}}
    <svg data-slot="spinner-icon" viewBox="0 0 24 24" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="{{ $gradientId }}-start" x1="50%" x2="50%" y1="5.271%" y2="91.793%">
                <stop offset="0%" stop-color="currentColor" />
                <stop offset="100%" stop-color="currentColor" stop-opacity=".55" />
            </linearGradient>
            <linearGradient id="{{ $gradientId }}-end" x1="50%" x2="50%" y1="15.24%" y2="87.15%">
                <stop offset="0%" stop-color="currentColor" stop-opacity="0" />
                <stop offset="100%" stop-color="currentColor" stop-opacity=".55" />
            </linearGradient>
        </defs>
        <g transform="translate(1.5 1.625)">
            <path fill="url(#{{ $gradientId }}-start)" d="M8.749.021a1.5 1.5 0 0 1 .497 2.958A7.5 7.5 0 0 0 3 10.375a7.5 7.5 0 0 0 7.5 7.5v3c-5.799 0-10.5-4.7-10.5-10.5C0 5.23 3.726.865 8.749.021" />
            <path fill="url(#{{ $gradientId }}-end)" d="M15.392 2.673a1.5 1.5 0 0 1 2.119-.115A10.48 10.48 0 0 1 21 10.375c0 5.8-4.701 10.5-10.5 10.5v-3a7.5 7.5 0 0 0 5.007-13.084a1.5 1.5 0 0 1-.115-2.118" />
        </g>
    </svg>
</span>
