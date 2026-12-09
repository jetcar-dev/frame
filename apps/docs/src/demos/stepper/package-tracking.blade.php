<div style="box-sizing: border-box; background: var(--jds-surface); box-shadow: var(--jds-surface-shadow); width: 420px; border-radius: calc(var(--jds-radius) * 2); padding: 1.5rem">
    <div style="margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem; font-weight: 500; letter-spacing: .025em">Order #DHL-472891</span>
        <span style="border-radius: 9999px; padding-inline: 0.625rem; padding-block: 0.125rem; font-size: 11px; font-weight: 500; background-color:color-mix(in oklch, var(--jds-accent) 12%, transparent);color:var(--jds-accent)">In Transit</span>
    </div>
    <h2 style="margin: 0; color: var(--jds-foreground); font-size: 22px; line-height: 1.25; font-weight: 700">Arriving Wednesday</h2>
    <p style="margin: 0; color: var(--jds-muted); margin-bottom: 1.25rem; font-size: .875rem; line-height: 1.25rem">Estimated delivery by 6:00 PM</p>
    <div style="background: var(--jds-surface-secondary); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; border-radius: calc(var(--jds-radius) * 1.5); padding-inline: 0.875rem; padding-block: 0.75rem">
        <div style="background: var(--jds-surface); color: var(--jds-muted); display: flex; width: 2.5rem; height: 2.5rem; align-items: center; justify-content: center; border-radius: var(--jds-radius)">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M13.5 10.421V5.475l-2 .714V8.25a.75.75 0 0 1-1.5 0V6.725l-2.25.804v6.088l4.777-1.792a1.5 1.5 0 0 0 .973-1.404m-2.254-5.734 1.6-.571a2 2 0 0 0-.175-.104L9.499 2.427a1.5 1.5 0 0 0-1.197-.063l-.941.353 3.724 1.862q.09.045.16.108M5.444 3.435l3.878 1.94-2.273.811-3.805-1.903q.108-.063.23-.109zm.806 4.029L2.5 5.589v5.057a1.5 1.5 0 0 0 .83 1.342l2.92 1.46zM1 5.579c0-.436.094-.856.266-1.236a.75.75 0 0 1 .2-.37c.342-.54.855-.968 1.48-1.203L7.777.96a3 3 0 0 1 2.394.125l3.172 1.586A3 3 0 0 1 15 5.354v5.067a3 3 0 0 1-1.947 2.809l-4.828 1.81a3 3 0 0 1-2.395-.125l-3.172-1.586A3 3 0 0 1 1 10.646z" clip-rule="evenodd"></path></svg>
        </div>
        <div style="display: flex; min-width: 0; flex: 1; flex-direction: column">
            <span style="color: var(--jds-foreground); font-size: .875rem; line-height: 1.25rem; font-weight: 600">DHL Express</span>
            <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem">TRK: 1Z 849 FL2 0347</span>
        </div>
        <x-jds::button size="sm" variant="ghost" is-icon-only aria-label="Copy tracking number" style="color: var(--jds-muted)">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12 2.5H8A1.5 1.5 0 0 0 6.5 4v1H8a3 3 0 0 1 3 3v1.5h1A1.5 1.5 0 0 0 13.5 8V4A1.5 1.5 0 0 0 12 2.5M11 11h1a3 3 0 0 0 3-3V4a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v1H4a3 3 0 0 0-3 3v4a3 3 0 0 0 3 3h4a3 3 0 0 0 3-3zM4 6.5h4A1.5 1.5 0 0 1 9.5 8v4A1.5 1.5 0 0 1 8 13.5H4A1.5 1.5 0 0 1 2.5 12V8A1.5 1.5 0 0 1 4 6.5" clip-rule="evenodd"></path></svg>
        </x-jds::button>
    </div>
    <x-jds::stepper id="stepper-package-tracking-0" :current-step="2.4" orientation="vertical" style="padding-inline: 0.25rem">
        <x-jds::stepper.step>
            <x-jds::stepper.indicator>
                <x-slot:active>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-slot:active>
                <x-slot:inactive>
                </x-slot:inactive>
            </x-jds::stepper.indicator>
            <x-jds::stepper.content style="flex: 1">
                <x-jds::stepper.title>Order Placed</x-jds::stepper.title>
                <x-jds::stepper.description>Payment verified successfully</x-jds::stepper.description>
            </x-jds::stepper.content>
            <span data-tracking-date style="flex-shrink: 0; text-align: right; font-size: 11px; white-space: nowrap">Mar 28, 10:45 AM</span>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator>
                <x-slot:active>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-slot:active>
                <x-slot:inactive>
                </x-slot:inactive>
            </x-jds::stepper.indicator>
            <x-jds::stepper.content style="flex: 1">
                <x-jds::stepper.title>Shipment Picked Up</x-jds::stepper.title>
                <x-jds::stepper.description>Picked up from warehouse</x-jds::stepper.description>
            </x-jds::stepper.content>
            <span data-tracking-date style="flex-shrink: 0; text-align: right; font-size: 11px; white-space: nowrap">Mar 29, 03:12 PM</span>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator>
                <x-slot:active>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-slot:active>
                <x-slot:inactive>
                </x-slot:inactive>
            </x-jds::stepper.indicator>
            <x-jds::stepper.content style="flex: 1">
                <x-jds::stepper.title>In Transit</x-jds::stepper.title>
                <x-jds::stepper.description>Cleared customs in Leipzig, DE</x-jds::stepper.description>
            </x-jds::stepper.content>
            <span data-tracking-date style="flex-shrink: 0; text-align: right; font-size: 11px; white-space: nowrap">Mar 31, 07:30 AM</span>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator>
                <x-slot:active>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-slot:active>
                <x-slot:inactive>
                </x-slot:inactive>
            </x-jds::stepper.indicator>
            <x-jds::stepper.content style="flex: 1">
                <x-jds::stepper.title>Out for Delivery</x-jds::stepper.title>
                <x-jds::stepper.description>Pending</x-jds::stepper.description>
            </x-jds::stepper.content>
            <span data-tracking-date style="flex-shrink: 0; text-align: right; font-size: 11px; white-space: nowrap">--</span>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
        <x-jds::stepper.step>
            <x-jds::stepper.indicator>
                <x-slot:active>
                    <x-jds::stepper.icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path></svg>
                    </x-jds::stepper.icon>
                </x-slot:active>
                <x-slot:inactive>
                </x-slot:inactive>
            </x-jds::stepper.indicator>
            <x-jds::stepper.content style="flex: 1">
                <x-jds::stepper.title>Delivered</x-jds::stepper.title>
                <x-jds::stepper.description>Pending</x-jds::stepper.description>
            </x-jds::stepper.content>
            <span data-tracking-date style="flex-shrink: 0; text-align: right; font-size: 11px; white-space: nowrap">--</span>
            <x-jds::stepper.separator />
        </x-jds::stepper.step>
    </x-jds::stepper>
    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem">
        <x-jds::button size="sm" style="flex: 1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M3.125 7a4.875 4.875 0 1 1 9.75 0c0 1.864-.774 2.962-1.687 3.815-.385.36-.765.65-1.17.958l-.365.28a9 9 0 0 0-.781.668c-.243.24-.535.575-.73 1.01a.34.34 0 0 1-.095.132l-.015.008s-.01.004-.032.004l-.032-.003-.015-.009a.34.34 0 0 1-.095-.131 3.4 3.4 0 0 0-.73-1.01 9 9 0 0 0-.781-.668q-.187-.145-.366-.28a15 15 0 0 1-1.169-.96C3.9 9.963 3.125 8.865 3.125 7M14.5 7c0 3.4-2.066 4.975-3.53 6.091-.634.485-1.156.882-1.345 1.305C9.355 15 8.788 15.5 8 15.5s-1.354-.5-1.625-1.104c-.19-.423-.71-.82-1.346-1.305C3.566 11.975 1.5 10.399 1.5 7a6.5 6.5 0 0 1 13 0m-5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0M11 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0" clip-rule="evenodd"></path></svg>
            Live Map Tracking
        </x-jds::button>
        <x-jds::button size="sm" variant="outline" style="flex: 1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M15 8A7 7 0 1 0 1 8v4h.01a3.25 3.25 0 0 0 3.24 3h.083C5.253 15 6 14.254 6 13.333v-3.166C6 9.247 5.254 8.5 4.333 8.5H4.25c-.644 0-1.245.188-1.75.51V8a5.5 5.5 0 1 1 11 0v1.01a3.24 3.24 0 0 0-1.75-.51h-.083c-.92 0-1.667.746-1.667 1.667v3.166c0 .92.746 1.667 1.667 1.667h.083a3.25 3.25 0 0 0 3.24-3H15zm-1.5 3.75A1.75 1.75 0 0 0 11.75 10h-.083a.167.167 0 0 0-.167.167v3.166c0 .092.075.167.167.167h.083a1.75 1.75 0 0 0 1.75-1.75M4.25 13.5a1.75 1.75 0 1 1 0-3.5h.083c.092 0 .167.075.167.167v3.166a.167.167 0 0 1-.167.167z" clip-rule="evenodd"></path></svg>
            Support
        </x-jds::button>
    </div>
</div>

<style>
    #stepper-package-tracking-0 [data-tracking-date] {
        color: var(--jds-muted);
    }
    #stepper-package-tracking-0 [data-status="active"] .jds-stepper__title,
    #stepper-package-tracking-0 [data-status="active"] [data-tracking-date] {
        color: var(--jds-stepper-active-color);
    }
    #stepper-package-tracking-0 [data-status="active"] [data-tracking-date] {
        font-weight: 500;
    }
</style>

