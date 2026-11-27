<div class="alert-example">
    <x-jds::alert>
        <x-jds::alert.indicator />
        <x-jds::alert.content>
            <x-jds::alert.title>New features available</x-jds::alert.title>
            <x-jds::alert.description>
                Explore what’s new, including dark mode and improvements for people who use assistive technology.
            </x-jds::alert.description>
        </x-jds::alert.content>
    </x-jds::alert>

    <x-jds::alert status="accent">
        <x-jds::alert.indicator />
        <x-jds::alert.content>
            <x-jds::alert.title>Update available</x-jds::alert.title>
            <x-jds::alert.description>
                A new version is ready. Refresh this page to get recent fixes and improvements to the application.
            </x-jds::alert.description>
            <x-jds::button class="alert-example__narrow-action" size="sm">Refresh</x-jds::button>
        </x-jds::alert.content>
        <x-jds::button class="alert-example__wide-action" size="sm">Refresh</x-jds::button>
    </x-jds::alert>

    <x-jds::alert status="danger">
        <x-jds::alert.indicator />
        <x-jds::alert.content>
            <x-jds::alert.title>Unable to connect to server</x-jds::alert.title>
            <x-jds::alert.description element-type="div">
                We couldn't reach the server. Try these steps before reconnecting.
                <ul>
                    <li>Check your internet connection</li>
                    <li>Reload the page</li>
                    <li>Clear the browser cache</li>
                </ul>
            </x-jds::alert.description>
            <x-jds::button class="alert-example__narrow-action" size="sm" variant="danger">Retry</x-jds::button>
        </x-jds::alert.content>
        <x-jds::button class="alert-example__wide-action" size="sm" variant="danger">Retry</x-jds::button>
    </x-jds::alert>

    <x-jds::alert status="success">
        <x-jds::alert.indicator />
        <x-jds::alert.content>
            <x-jds::alert.title>Changes to your profile were saved</x-jds::alert.title>
        </x-jds::alert.content>
        <x-jds::close-button />
    </x-jds::alert>

    <x-jds::alert status="accent">
        <x-jds::alert.indicator>
            <x-jds::spinner size="sm" />
        </x-jds::alert.indicator>
        <x-jds::alert.content>
            <x-jds::alert.title>Processing your request…</x-jds::alert.title>
            <x-jds::alert.description>
                Please wait while we sync your data. This may take a few moments to complete.
            </x-jds::alert.description>
        </x-jds::alert.content>
    </x-jds::alert>

    <x-jds::alert status="warning">
        <x-jds::alert.indicator />
        <x-jds::alert.content>
            <x-jds::alert.title>Scheduled maintenance notice</x-jds::alert.title>
            <x-jds::alert.description>
                The application will be temporarily unavailable this Sunday from 2:00 AM to 6:00 AM UTC while we perform scheduled maintenance.
            </x-jds::alert.description>
        </x-jds::alert.content>
    </x-jds::alert>
</div>

<style>
    .alert-example {
        display: grid;
        width: min(100%, 36rem);
        gap: 1rem;
    }

    .alert-example ul {
        margin: .5rem 0 0;
        padding: 0;
        list-style: disc inside;
    }

    .alert-example li + li { margin-block-start: .25rem; }
    .alert-example__narrow-action { margin-block-start: .5rem; }
    .alert-example .alert-example__wide-action { display: none; }

    @media (width >= 40rem) {
        .alert-example .alert-example__narrow-action { display: none; }
        .alert-example .alert-example__wide-action { display: inline-flex; }
    }
</style>
