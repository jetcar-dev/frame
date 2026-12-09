@php
    $colors = ['accent', 'default', 'success', 'warning', 'danger'];
    $rows = [
        ['Letter', 'default', 'text'],
        ['Letter soft', 'soft', 'text'],
        ['Icon', 'default', 'icon'],
        ['Icon soft', 'soft', 'icon'],
        ['Image', 'default', 'image'],
    ];
@endphp

<div class="avatar-matrix" role="region" aria-label="Avatar variants by color" tabindex="0">
    <div class="avatar-matrix__table" role="table" aria-label="Avatar variants">
        <div class="avatar-matrix__row" role="row">
            <span aria-hidden="true"></span>
            @foreach ($colors as $color)
                <span class="avatar-matrix__color" role="columnheader">{{ $color }}</span>
            @endforeach
        </div>
        <x-jds::separator aria-hidden="true" />
        @foreach ($rows as [$label, $variant, $content])
            <div class="avatar-matrix__row" role="row">
                <span class="avatar-matrix__label" role="rowheader">{{ $label }}</span>
                @foreach ($colors as $index => $color)
                    <div class="avatar-matrix__cell" role="cell">
                        <x-jds::avatar :variant="$variant" :color="$color">
                            @if ($content === 'image')
                                <x-jds::avatar.image src="/images/avatar/portrait-{{ $index + 1 }}.webp" alt="{{ ucfirst($color) }} Avatar" />
                            @endif
                            <x-jds::avatar.fallback>
                                @if ($content === 'icon')
                                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                        <circle cx="8" cy="5" r="2.5" />
                                        <path d="M3 13a5 5 0 0 1 10 0" />
                                    </svg>
                                @else
                                    {{ $content === 'image' ? strtoupper($color[0]) : 'AG' }}
                                @endif
                            </x-jds::avatar.fallback>
                        </x-jds::avatar>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

<style>
    .avatar-matrix { max-width: 100%; min-width: 0; overflow-x: auto; }
    .avatar-matrix:focus-visible { outline: 2px solid var(--jds-focus); outline-offset: -2px; }
    .avatar-matrix__table { display: grid; width: max-content; gap: 1rem; }
    .avatar-matrix__row { display: grid; grid-template-columns: 6rem repeat(5, 5rem); gap: .75rem; align-items: center; }
    .avatar-matrix__color { color: var(--jds-muted); font-size: .75rem; line-height: 1rem; text-align: center; text-transform: capitalize; }
    .avatar-matrix__label { color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem; }
    .avatar-matrix__cell { display: flex; justify-content: center; }
</style>
