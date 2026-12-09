<div style="display: flex; gap: 2.5rem">
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Accent</span>
        <x-jds::stepper id="stepper-custom-color-vertical-0" :current-step="2" orientation="vertical">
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
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Success</span>
        <x-jds::stepper id="stepper-custom-color-vertical-1" :current-step="2" orientation="vertical" style="--jds-stepper-active-color:var(--jds-success);--jds-stepper-complete-color:var(--jds-success);--jds-stepper-complete-fg:var(--jds-success-foreground)">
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
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Danger</span>
        <x-jds::stepper id="stepper-custom-color-vertical-2" :current-step="2" orientation="vertical" style="--jds-stepper-active-color:var(--jds-danger);--jds-stepper-complete-color:var(--jds-danger);--jds-stepper-complete-fg:var(--jds-danger-foreground)">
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
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Inverted</span>
        <x-jds::stepper id="stepper-custom-color-vertical-3" :current-step="2" orientation="vertical" style="--jds-stepper-active-color:var(--jds-foreground);--jds-stepper-complete-color:var(--jds-foreground);--jds-stepper-complete-fg:var(--jds-background);--jds-stepper-inactive-border:var(--jds-foreground);--jds-stepper-inactive-fg:var(--jds-foreground)">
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
