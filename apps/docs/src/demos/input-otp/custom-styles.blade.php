<style>
    .account-otp .account-otp-slot {
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: .5rem;
        background-color: var(--jds-default);
    }

    .account-otp .account-otp-slot[data-active="true"] {
        border-color: color-mix(in oklab, var(--jds-accent) 40%, transparent);
        background-color: var(--jds-accent-soft);
    }

    .account-otp .account-otp-separator {
        background-color: var(--jds-border);
    }
</style>

<div style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 18rem);">
    <x-jds::label for="custom-code">Verify account</x-jds::label>
    <x-jds::input-otp id="custom-code" class="account-otp" max-length="6">
        <x-jds::input-otp.group>
            <x-jds::input-otp.slot :index="0" class="account-otp-slot" />
            <x-jds::input-otp.slot :index="1" class="account-otp-slot" />
            <x-jds::input-otp.slot :index="2" class="account-otp-slot" />
        </x-jds::input-otp.group>
        <x-jds::input-otp.separator class="account-otp-separator" />
        <x-jds::input-otp.group>
            <x-jds::input-otp.slot :index="3" class="account-otp-slot" />
            <x-jds::input-otp.slot :index="4" class="account-otp-slot" />
            <x-jds::input-otp.slot :index="5" class="account-otp-slot" />
        </x-jds::input-otp.group>
    </x-jds::input-otp>
    <x-jds::link href="#" style="font-size: .875rem;">Resend code</x-jds::link>
</div>
