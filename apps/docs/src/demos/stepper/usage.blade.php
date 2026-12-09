<div style="width: 500px">
    <x-jds::stepper id="stepper-usage-0" :current-step="1" interactive>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator />
            <x-jds::stepper.content>
                <x-jds::stepper.title>Cart</x-jds::stepper.title>
            </x-jds::stepper.content>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator />
            <x-jds::stepper.content>
                <x-jds::stepper.title>Shipping</x-jds::stepper.title>
            </x-jds::stepper.content>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator />
            <x-jds::stepper.content>
                <x-jds::stepper.title>Payment</x-jds::stepper.title>
            </x-jds::stepper.content>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator />
            <x-jds::stepper.content>
                <x-jds::stepper.title>Confirmation</x-jds::stepper.title>
            </x-jds::stepper.content>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
    </x-jds::stepper>
</div>
