<div style="width: 320px">
    <x-jds::stepper id="stepper-vertical-0" :current-step="1" orientation="vertical" interactive>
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
