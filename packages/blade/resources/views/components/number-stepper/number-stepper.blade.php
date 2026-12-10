<div {{ $rootAttributes() }}>
    @if ($label !== null)
        <label id="{{ $uid }}-label" for="{{ $inputId() }}" class="jds-number-stepper__label">{{ $label }}</label>
    @endif
    @if ($slot->isEmpty())
        <x-jds::number-stepper.group>
            <x-jds::number-stepper.decrement-button />
            <x-jds::number-stepper.value />
            <x-jds::number-stepper.increment-button />
        </x-jds::number-stepper.group>
    @else
        {{ $slot }}
    @endif
    <input {{ $inputAttributes() }}>
</div>
