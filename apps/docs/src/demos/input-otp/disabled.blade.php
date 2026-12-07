<div style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <x-jds::label for="disabled-code" is-disabled>Verify account</x-jds::label>
    <x-jds::description id="disabled-code-description">Code verification is currently disabled</x-jds::description>
    <x-jds::input-otp id="disabled-code" max-length="6" is-disabled aria-describedby="disabled-code-description">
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
</div>
