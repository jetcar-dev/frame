<x-jds::checkbox-group class="notification-channels" name="channels[]" :default-value="['email']">
    <x-jds::label>Notification channels</x-jds::label>
    <x-jds::description>Choose how we should reach you for account updates.</x-jds::description>
    @foreach (['email' => 'Email', 'sms' => 'SMS', 'push' => 'Push'] as $value => $label)
        <x-jds::checkbox :value="$value">
            <x-slot:content>
                <x-jds::checkbox.control>
                    <x-jds::checkbox.indicator />
                </x-jds::checkbox.control>
                {{ $label }}
            </x-slot:content>
        </x-jds::checkbox>
    @endforeach
</x-jds::checkbox-group>

<style>
    .notification-channels { gap: .75rem; }
    .notification-channels [data-slot="checkbox"] { margin-top: 0; }
    .notification-channels .jds-checkbox__control { background-color: var(--jds-success-soft); }
    .notification-channels .jds-checkbox__control::before { background-color: var(--jds-success); }
    .notification-channels [data-slot="checkbox-default-indicator--checkmark"] { color: var(--jds-success-foreground); }
</style>
