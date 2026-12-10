<x-jds::select.indicator :attributes="$attributes->class('jds-inline-select__indicator')">
    @if ($slot->isEmpty())
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4.5 6 3.5-3.5L11.5 6m-7 4 3.5 3.5 3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
    @else
        {{ $slot }}
    @endif
</x-jds::select.indicator>
