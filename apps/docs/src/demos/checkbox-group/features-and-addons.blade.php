{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<section class="notification-options">
    <x-jds::checkbox-group name="notifications[]">
        <x-jds::label>Notification preferences</x-jds::label>
        <x-jds::description>Choose how you want to receive updates</x-jds::description>

        <div class="notification-options__list">
            @foreach ([
                ['email', 'Email Notifications', 'Receive updates via email', 'M3.5 4h9c.25 0 .485.06.692.169L8.75 7.5a1.25 1.25 0 0 1-1.5 0L2.808 4.169C3.015 4.06 3.251 4 3.5 4M2.001 5.438 2 5.5v5A1.5 1.5 0 0 0 3.5 12h9a1.5 1.5 0 0 0 1.5-1.5v-5l-.001-.062L9.65 8.7a2.75 2.75 0 0 1-3.3 0zM.5 5.5a3 3 0 0 1 3-3h9a3 3 0 0 1 3 3v5a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3z'],
                ['sms', 'SMS Alerts', 'Get instant SMS notifications', 'm4.843 10.944-.194 2.335a.204.204 0 0 0 .339.17l2.21-1.964.589.013L8 11.5c1.695 0 3.087-.44 4.02-1.177.89-.702 1.48-1.76 1.48-3.323s-.59-2.62-1.48-3.323C11.087 2.94 9.695 2.5 8 2.5s-3.087.44-4.02 1.177C3.09 4.38 2.5 5.437 2.5 7c0 1.648.656 2.742 1.648 3.448zm1.141 3.625 1.77-1.572Q7.875 13 8 13c3.866 0 7-2 7-6s-3.134-6-7-6-7 2-7 6c0 2.117.878 3.674 2.277 4.67l-.123 1.484a1.704 1.704 0 0 0 2.83 1.415'],
                ['push', 'Push Notifications', 'Browser and mobile push alerts', 'm4.665 7.822.62-3.096a2.77 2.77 0 0 1 5.43 0l.62 3.096a4.8 4.8 0 0 0 1.305 2.44l.194.193a.567.567 0 0 1-.273.953l-.821.19a16.6 16.6 0 0 1-7.48 0l-.82-.19a.567.567 0 0 1-.274-.953l.194-.193a4.77 4.77 0 0 0 1.305-2.44m-1.47-.294.619-3.096a4.27 4.27 0 0 1 8.372 0l.62 3.096c.126.634.438 1.216.895 1.673l.194.194a2.066 2.066 0 0 1-.997 3.475l-.821.19q-1.053.24-2.12.358a2 2 0 0 1-3.913 0 18 18 0 0 1-2.12-.359l-.822-.19a2.067 2.067 0 0 1-.997-3.474L2.3 9.2c.457-.457.769-1.04.895-1.673'],
            ] as [$value, $label, $help, $icon])
                <x-jds::checkbox :value="$value" variant="secondary" size="lg" rounded>
                    <x-slot:content class="notification-options__item">
                        <x-jds::checkbox.control>
                            <x-jds::checkbox.indicator />
                        </x-jds::checkbox.control>
                        <svg class="notification-options__icon" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="{{ $icon }}" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" />
                        </svg>
                        <span class="notification-options__text">
                            <span>{{ $label }}</span>
                            <x-jds::description>{{ $help }}</x-jds::description>
                        </span>
                    </x-slot:content>
                </x-jds::checkbox>
            @endforeach
        </div>
    </x-jds::checkbox-group>
</section>

<style>
    .notification-options {
        box-sizing: border-box;
        width: 100%;
        padding: 2rem 1rem;
    }
    .notification-options__list, .notification-options__text { display: flex; flex-direction: column; }
    .notification-options__list { gap: .5rem; }
    .notification-options__text { gap: .25rem; min-width: 0; }
    .notification-options__item {
        box-sizing: border-box;
        width: 100%;
        gap: 1rem;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        border-radius: calc(var(--jds-radius) * 3);
        background-color: var(--jds-surface);
        transition: background-color 150ms var(--jds-ease-out);
    }
    .notification-options__item[data-selected="true"] { background-color: color-mix(in oklab, var(--jds-accent) 10%, transparent); }
    .notification-options__item .jds-checkbox__control { position: absolute; inset-inline-end: 1rem; top: .75rem; }
    .notification-options__icon { flex: none; width: 1.25rem; height: 1.25rem; color: var(--jds-accent-soft-foreground); }

    @media (prefers-reduced-motion: reduce) {
        .notification-options__item { transition: none; }
    }
</style>
