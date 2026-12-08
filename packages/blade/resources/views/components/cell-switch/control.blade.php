@aware(['jdsCellSwitch' => null])
<x-jds::switch.control :attributes="$attributes->class(['jds-cell-switch__control', 'jds-cell-switch__control--secondary' => $jdsCellSwitch()->variant === 'secondary'])">
    @if ($slot->isEmpty())
        <x-jds::switch.thumb />
    @else
        {{ $slot }}
    @endif
</x-jds::switch.control>
