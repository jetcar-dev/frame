<div style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <div style="display: flex; flex-direction: column; gap: .25rem;">
        <x-jds::label for="account-code">Verify account</x-jds::label>
        <x-jds::description id="account-code-description">We've sent a code to a****@gmail.com</x-jds::description>
    </div>
    <x-jds::input-otp id="account-code" max-length="6" aria-describedby="account-code-description">
        <x-jds::input-otp.group>
            <x-jds::input-otp.slot :index="0" />
            <x-jds::input-otp.slot :index="1" />
            <x-jds::input-otp.slot :index="2" />
        </x-jds::input-otp.group>
        <x-jds::input-otp.separator />
        <x-jds::input-otp.group>
            <x-jds::input-otp.slot :index="3" />
            <x-jds::input-otp.slot :index="4" />
            <x-jds::input-otp.slot :index="5" />
        </x-jds::input-otp.group>
    </x-jds::input-otp>
    <div style="display: flex; align-items: center; gap: 5px; padding: .25rem .25rem 0;">
        <span style="font-size: .875rem; color: var(--jds-muted);">Didn't receive a code?</span>
        <x-jds::link href="#" style="text-decoration: underline;">Resend</x-jds::link>
    </div>
</div>
