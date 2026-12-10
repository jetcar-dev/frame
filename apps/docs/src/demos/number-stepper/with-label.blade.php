<x-jds::number-stepper label="Guests" aria-describedby="max-guests" :default-value="1" :min-value="1" :max-value="10">
    <x-jds::number-stepper.group>
        <x-jds::number-stepper.decrement-button />
        <x-jds::number-stepper.value />
        <x-jds::number-stepper.increment-button />
    </x-jds::number-stepper.group>
    <span id="max-guests" style="font-size:.75rem;line-height:1rem;color:var(--jds-muted)">Maximum 10 guests per reservation</span>
</x-jds::number-stepper>
