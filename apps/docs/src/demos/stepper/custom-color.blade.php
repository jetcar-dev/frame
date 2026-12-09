<div style="display: flex; flex-direction: column; gap: 1.5rem">
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Accent (default)</span>
        <div style="width: 500px">
            <x-jds::stepper id="stepper-custom-color-0" :current-step="2">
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
    </div>
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Success</span>
        <div style="width: 500px">
            <x-jds::stepper id="stepper-custom-color-1" :current-step="2" style="--jds-stepper-active-color:var(--jds-success);--jds-stepper-complete-color:var(--jds-success);--jds-stepper-complete-fg:var(--jds-success-foreground)">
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
    </div>
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Danger</span>
        <div style="width: 500px">
            <x-jds::stepper id="stepper-custom-color-2" :current-step="2" style="--jds-stepper-active-color:var(--jds-danger);--jds-stepper-complete-color:var(--jds-danger);--jds-stepper-complete-fg:var(--jds-danger-foreground)">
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
    </div>
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Warning</span>
        <div style="width: 500px">
            <x-jds::stepper id="stepper-custom-color-3" :current-step="2" style="--jds-stepper-active-color:var(--jds-warning);--jds-stepper-complete-color:var(--jds-warning);--jds-stepper-complete-fg:var(--jds-warning-foreground)">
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
    </div>
    <div style="display: flex; flex-direction: column; gap: 0.375rem">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500">Inverted</span>
        <div style="width: 500px">
            <x-jds::stepper id="stepper-custom-color-4" :current-step="2" style="--jds-stepper-active-color:var(--jds-foreground);--jds-stepper-complete-color:var(--jds-foreground);--jds-stepper-complete-fg:var(--jds-background);--jds-stepper-inactive-border:var(--jds-foreground);--jds-stepper-inactive-fg:var(--jds-foreground)">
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
    </div>
</div>
