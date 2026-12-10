<x-jds::number-stepper aria-label="Items" :default-value="3" :min-value="0">
    <x-jds::number-stepper.group>
        <x-jds::number-stepper.decrement-button />
        <x-jds::number-stepper.value suffix=" items" style="padding-inline:.5rem;gap:.25rem;font-weight:600;" />
        <x-jds::number-stepper.increment-button />
    </x-jds::number-stepper.group>
</x-jds::number-stepper>
