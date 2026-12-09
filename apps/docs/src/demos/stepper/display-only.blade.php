<div style="display: flex; flex-direction: column; gap: 2rem">
    <div style="width: 500px">
        <x-jds::stepper id="stepper-display-only-0" :current-step="2">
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
    <div style="width: 280px">
        <x-jds::stepper id="stepper-display-only-1" :current-step="2" orientation="vertical">
            <x-jds::stepper.step>
                <x-jds::stepper.indicator />
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Account</x-jds::stepper.title>
                    <x-jds::stepper.description>Create your account</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator />
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Profile</x-jds::stepper.title>
                    <x-jds::stepper.description>Set up your profile</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator />
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Settings</x-jds::stepper.title>
                    <x-jds::stepper.description>Configure preferences</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator />
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Review</x-jds::stepper.title>
                    <x-jds::stepper.description>Review and confirm</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
        </x-jds::stepper>
    </div>
</div>
