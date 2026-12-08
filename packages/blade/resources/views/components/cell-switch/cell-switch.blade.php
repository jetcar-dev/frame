@php($state = $stateAttributes($cellInputAttributes()))
<div {{ $fieldAttributes($attributes)->merge($state) }}>
    @if ($slot->isEmpty() || \Jetcar\Jds\Support\SlotContent::isPlainText($slot))
        <x-jds::cell-switch.trigger>
            <span class="jds-cell-switch__text">
                <x-jds::cell-switch.label>{{ $label ?? $slot }}</x-jds::cell-switch.label>
                @if ($descriptionId())
                    <x-jds::description element-type="span" :id="$descriptionId()" class="jds-cell-switch__description">{{ $description }}</x-jds::description>
                @endif
            </span>
            <x-jds::cell-switch.control />
        </x-jds::cell-switch.trigger>
    @else
        {{ $slot }}
    @endif
</div>
