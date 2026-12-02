<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 13rem), 1fr)); gap: 1rem; width: min(100%, 32rem);">
    <x-jds::time-field locale="ko-KR" hour-cycle="12" default-value="15:30">
        <x-jds::label>한국 · 12시간제</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
    </x-jds::time-field>

    <x-jds::time-field locale="ko-KR" hour-cycle="24" granularity="second" default-value="15:30">
        <x-jds::label>한국 · 24시간제</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
    </x-jds::time-field>

    <x-jds::time-field locale="en-US" default-value="15:30">
        <x-jds::label>United States</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
    </x-jds::time-field>

    <x-jds::time-field locale="de-DE" default-value="15:30">
        <x-jds::label>Deutschland</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
    </x-jds::time-field>
</div>
