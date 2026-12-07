<div style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <x-jds::label for="short-pin">Enter PIN</x-jds::label>
    <x-jds::input-otp id="short-pin" max-length="4">
        <x-jds::input-otp.group>
            <x-jds::input-otp.slot :index="0" />
            <x-jds::input-otp.slot :index="1" />
            <x-jds::input-otp.slot :index="2" />
            <x-jds::input-otp.slot :index="3" />
        </x-jds::input-otp.group>
    </x-jds::input-otp>
</div>
