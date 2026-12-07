<div style="display: flex; flex-direction: column; gap: 1.5rem; width: min(100%, 280px);">
    @foreach (['primary', 'secondary'] as $variant)
        <div style="display: flex; flex-direction: column; gap: .5rem;">
            <x-jds::label :for="'otp-'.$variant">{{ ucfirst($variant) }} variant</x-jds::label>
            <x-jds::input-otp :id="'otp-'.$variant" max-length="6" :variant="$variant">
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
    @endforeach
</div>
