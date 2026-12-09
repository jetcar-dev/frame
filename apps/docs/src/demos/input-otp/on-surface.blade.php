<x-jds::surface style="display: flex; flex-direction: column; gap: .5rem; box-sizing: border-box; width: min(100%, 328px); padding: 1.5rem; border-radius: 1.5rem;">
    <div style="display: flex; flex-direction: column; gap: .25rem;">
        <x-jds::label for="surface-code">Verify account</x-jds::label>
        <x-jds::description id="surface-code-description">We've sent a code to a****@gmail.com</x-jds::description>
    </div>
    <x-jds::input-otp id="surface-code" max-length="6" variant="secondary" aria-describedby="surface-code-description">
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
</x-jds::surface>
