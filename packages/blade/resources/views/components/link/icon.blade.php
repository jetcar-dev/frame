@php($hasIcon = $slot->hasActualContent())
<span {{ $attributes->class('jds-link__icon')->merge(['data-slot' => 'link-icon', 'data-default-icon' => $hasIcon ? null : 'true', 'aria-hidden' => 'true']) }}>
    @if ($hasIcon)
        {{ $slot }}
    @else
        {{-- HeroUI default icon. Copyright 2025 NextUI Inc. Licensed under Apache-2.0. --}}
        <svg data-slot="link-default-icon" aria-hidden="true" role="presentation" width="9" height="9" viewBox="0 0 7 7" xmlns="http://www.w3.org/2000/svg" fill="none">
            <path fill="currentColor" d="M1.20592 6.84333L0.379822 6.01723L4.52594 1.8672H1.37819L1.38601 0.731812H6.48742V5.83714H5.34421L5.35203 2.6933L1.20592 6.84333Z" />
        </svg>
    @endif
</span>
