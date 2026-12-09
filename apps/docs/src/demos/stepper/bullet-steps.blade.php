<div style="display: flex; flex-direction: column; gap: 2rem">
    <div style="width: 500px">
        <x-jds::stepper id="stepper-bullet-steps-0" :current-step="1" interactive>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Cart</x-jds::stepper.title>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Shipping</x-jds::stepper.title>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Payment</x-jds::stepper.title>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Confirmation</x-jds::stepper.title>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
        </x-jds::stepper>
    </div>
    <div style="width: 280px">
        <x-jds::stepper id="stepper-bullet-steps-1" :current-step="1" orientation="vertical" interactive>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Account</x-jds::stepper.title>
                    <x-jds::stepper.description>Create your account</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Profile</x-jds::stepper.title>
                    <x-jds::stepper.description>Set up your profile</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Settings</x-jds::stepper.title>
                    <x-jds::stepper.description>Configure preferences</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
            <x-jds::stepper.step>
                <x-jds::stepper.indicator>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-jds::stepper.indicator>
                <x-jds::stepper.content>
                    <x-jds::stepper.title>Review</x-jds::stepper.title>
                    <x-jds::stepper.description>Review and confirm</x-jds::stepper.description>
                </x-jds::stepper.content>
                <x-jds::stepper.separator />
            </x-jds::stepper.step>
        </x-jds::stepper>
    </div>
</div>
<script>
    const horizontal = document.getElementById('stepper-bullet-steps-0');
    const vertical = document.getElementById('stepper-bullet-steps-1');
    horizontal.onchange = () => vertical.currentStep = horizontal.currentStep;
    vertical.onchange = () => horizontal.currentStep = vertical.currentStep;
</script>
