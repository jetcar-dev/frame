<div style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <x-jds::label for="letter-code">Enter code (letters only)</x-jds::label>
    <x-jds::description id="letter-code-description">Only alphabetic characters are allowed</x-jds::description>
    <x-jds::input-otp id="letter-code" max-length="6" input-mode="text" pattern="[A-Za-z]+" aria-describedby="letter-code-description">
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
