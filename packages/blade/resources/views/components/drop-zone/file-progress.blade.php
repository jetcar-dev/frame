@props(['size' => 'sm', 'color' => 'accent', 'value' => 0, 'minValue' => 0, 'maxValue' => 100, 'isIndeterminate' => false, 'valueLabel' => null])
<x-jds::progress-bar :size="$size" :color="$color" :value="$value" :min-value="$minValue" :max-value="$maxValue" :is-indeterminate="$isIndeterminate" :value-label="$valueLabel" :attributes="$attributes->class('jds-drop-zone__file-progress')->merge(['data-slot' => 'drop-zone-file-progress', 'aria-label' => 'Upload progress'])">
    @if ($slot->isEmpty())<x-jds::drop-zone.file-progress-track><x-jds::drop-zone.file-progress-fill /></x-jds::drop-zone.file-progress-track>@else{{ $slot }}@endif
</x-jds::progress-bar>
