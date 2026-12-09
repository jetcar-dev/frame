<div style="display: flex; width: 600px; flex-direction: column; gap: 1.5rem">
    <x-jds::stepper id="stepper-controlled-0" :current-step="0" interactive>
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
    <div style="display: flex; align-items: center; justify-content: space-between">
        <x-jds::button size="sm" variant="outline" :is-disabled="true" id="stepper-back">Previous</x-jds::button>
        <span id="stepper-output" style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem">Step 1 of 4</span>
        <x-jds::button size="sm" id="stepper-next">Next</x-jds::button>
    </div>
</div>
<script>
    const stepper = document.getElementById('stepper-controlled-0');
    const back = document.getElementById('stepper-back');
    const next = document.getElementById('stepper-next');

    function showStep(value) {
        stepper.currentStep = Math.max(0, Math.min(3, value));
        back.disabled = stepper.currentStep === 0;
        next.disabled = stepper.currentStep === 3;
        document.getElementById('stepper-output').textContent = 'Step ' + (stepper.currentStep + 1) + ' of 4';
    }
    stepper.onchange = () => showStep(stepper.currentStep);
    back.onclick = () => showStep(stepper.currentStep - 1);
    next.onclick = () => showStep(stepper.currentStep + 1);
</script>
