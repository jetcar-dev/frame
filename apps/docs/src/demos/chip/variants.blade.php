@php($colors = ['accent', 'default', 'success', 'warning', 'danger'])

{{-- CircleDashed from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT. --}}
<svg aria-hidden="true" style="position: absolute; width: 0; height: 0; overflow: hidden;" xmlns="http://www.w3.org/2000/svg">
    <symbol id="chip-matrix-circle-dashed" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M6.906 1.085a7 7 0 0 1 2.188 0 .75.75 0 0 1-.232 1.482 5.6 5.6 0 0 0-1.724 0 .75.75 0 0 1-.232-1.482M4.933 2.502a.75.75 0 0 1-.166 1.048c-.466.34-.878.75-1.217 1.217a.75.75 0 0 1-1.213-.882 7 7 0 0 1 1.548-1.548.75.75 0 0 1 1.048.165m6.135 0a.75.75 0 0 1 1.047-.165 7 7 0 0 1 1.548 1.548.75.75 0 0 1-1.213.882 5.5 5.5 0 0 0-1.217-1.217.75.75 0 0 1-.165-1.048M1.943 6.28a.75.75 0 0 1 .624.857 5.6 5.6 0 0 0 0 1.724.75.75 0 0 1-1.482.232 7 7 0 0 1 0-2.188.75.75 0 0 1 .858-.625m12.115 0a.75.75 0 0 1 .857.625 7 7 0 0 1 0 2.188.75.75 0 1 1-1.482-.232 5.5 5.5 0 0 0 0-1.724.75.75 0 0 1 .624-.857M2.502 11.068a.75.75 0 0 1 1.048.165c.34.466.75.878 1.217 1.217a.75.75 0 0 1-.882 1.213 7 7 0 0 1-1.548-1.548.75.75 0 0 1 .165-1.047m10.996 0a.75.75 0 0 1 .165 1.047 7 7 0 0 1-1.548 1.548.75.75 0 0 1-.883-1.213 5.5 5.5 0 0 0 1.218-1.217.75.75 0 0 1 1.048-.165m-7.217 2.99a.75.75 0 0 1 .857-.625 5.5 5.5 0 0 0 1.724 0 .75.75 0 0 1 .232 1.482 7 7 0 0 1-2.188 0 .75.75 0 0 1-.625-.857" clip-rule="evenodd" />
    </symbol>
</svg>

<div class="chip-matrix" tabindex="0" role="region" aria-label="Chip variants by size, style, and color">
    <div class="chip-matrix__panels">
        @foreach (['lg', 'md', 'sm'] as $size)
            <section class="chip-matrix__section">
                <h3 id="chip-matrix-{{ $size }}">{{ $size }}</h3>
                <div class="chip-matrix__table" role="table" aria-labelledby="chip-matrix-{{ $size }}">
                    <div class="chip-matrix__row" role="row">
                        <span role="columnheader" aria-label="Variant"></span>
                        @foreach ($colors as $color)
                            <span class="chip-matrix__color" role="columnheader">{{ $color }}</span>
                        @endforeach
                    </div>
                    <div class="chip-matrix__rows" role="rowgroup">
                        @foreach (['primary', 'secondary', 'tertiary', 'soft'] as $variant)
                            <div class="chip-matrix__row" role="row">
                                <span class="chip-matrix__variant" role="rowheader">{{ $variant }}</span>
                                @foreach ($colors as $color)
                                    <div class="chip-matrix__cell" role="cell">
                                        <x-jds::chip :color="$color" :size="$size" :variant="$variant">
                                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16"><use href="#chip-matrix-circle-dashed" /></svg>
                                            <x-jds::chip.label>Label</x-jds::chip.label>
                                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16"><use href="#chip-matrix-circle-dashed" /></svg>
                                        </x-jds::chip>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @unless ($loop->last)
                <x-jds::separator />
            @endunless
        @endforeach
    </div>
</div>

<style>
    .chip-matrix { width: 100%; min-width: 0; overflow-x: auto; }
    .chip-matrix:focus-visible { outline: 2px solid var(--jds-focus); outline-offset: -2px; }
    .chip-matrix__panels { display: grid; gap: 2rem; width: max-content; }
    .chip-matrix__section, .chip-matrix__table { display: grid; gap: 1rem; }
    .chip-matrix h3 { margin: 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem; font-weight: 600; text-transform: uppercase; }
    .chip-matrix__rows { display: grid; gap: .75rem; }
    .chip-matrix__row { display: grid; grid-template-columns: 6rem repeat(5, 130px); gap: .75rem; align-items: center; }
    .chip-matrix__color { color: var(--jds-muted); font-size: .75rem; line-height: 1rem; text-align: center; text-transform: capitalize; }
    .chip-matrix__variant { color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem; text-transform: capitalize; }
    .chip-matrix__cell { display: flex; justify-content: center; }
</style>
