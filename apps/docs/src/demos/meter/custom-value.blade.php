@php($revenue = 750)

<x-jds::meter
    :value="$revenue"
    max-value="1000"
    :value-label="'$' . number_format($revenue, 2, '.', ',')"
    style="max-width: 16rem;"
>
    <x-jds::label>Revenue</x-jds::label>
    <x-jds::meter.output />
    <x-jds::meter.track>
        <x-jds::meter.fill />
    </x-jds::meter.track>
</x-jds::meter>
