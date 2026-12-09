<div style="display: flex; width: 100%; gap: 2rem">
    <div style="width: 200px">
        <x-jds::stepper id="stepper-controlled-vertical-0" :current-step="0" orientation="vertical" interactive>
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
    <div style="display: flex; width: 400px; flex-direction: column; gap: 1rem">
        <div style="background: var(--jds-surface); border-radius: calc(var(--jds-radius) * 1.5); padding: 1.5rem; box-shadow: 0 1px 3px #0000001a, 0 1px 2px -1px #0000001a">
            <h3 id="stepper-heading" style="margin: 0; color: var(--jds-foreground); margin-bottom: 0.5rem; font-size: 1.125rem; line-height: 1.75rem; font-weight: 600">Account</h3>
            <p id="stepper-description" style="margin: 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem">Create your account</p>
        </div>
        <div style="display: flex; gap: 0.75rem">
            <x-jds::button size="sm" variant="outline" :is-disabled="true" id="stepper-back">Back</x-jds::button>
            <x-jds::button size="sm" id="stepper-next">Continue</x-jds::button>
        </div>
    </div>
</div>
<script>
    const stepper = document.getElementById('stepper-controlled-vertical-0');
    const back = document.getElementById('stepper-back');
    const next = document.getElementById('stepper-next');

    function showStep(value) {
        stepper.currentStep = Math.max(0, Math.min(3, value));
        back.disabled = stepper.currentStep === 0;
        next.disabled = stepper.currentStep === 3;
        const selected = stepper.steps[stepper.currentStep];
        document.getElementById('stepper-heading').textContent = selected.querySelector('[data-slot="stepper-title"]').textContent;
        document.getElementById('stepper-description').textContent = selected.querySelector('[data-slot="stepper-description"]').textContent;
    }
    stepper.onchange = () => showStep(stepper.currentStep);
    back.onclick = () => showStep(stepper.currentStep - 1);
    next.onclick = () => showStep(stepper.currentStep + 1);
</script>
