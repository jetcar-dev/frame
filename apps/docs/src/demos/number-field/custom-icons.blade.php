<x-jds::number-field name="width" default-value="1024" min-value="0" style="width: min(100%, 16rem);">
    <x-jds::label>Width (Custom Icons)</x-jds::label>
    <x-jds::number-field.group>
        <x-jds::number-field.decrement-button>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16"><path d="M6.75 11a4.25 4.25 0 1 0 0-8.5a4.25 4.25 0 0 0 0 8.5m0 1.5a5.73 5.73 0 0 0 3.501-1.188l2.719 2.718a.75.75 0 1 0 1.06-1.06l-2.718-2.719A5.75 5.75 0 1 0 6.75 12.5m-2-6.5a.75.75 0 0 0 0 1.5h4a.75.75 0 0 0 0-1.5z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" /></svg>
        </x-jds::number-field.decrement-button>
        <x-jds::number-field.input style="width: 120px;" />
        <x-jds::number-field.increment-button>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16"><path d="M6.75 11a4.25 4.25 0 1 0 0-8.5a4.25 4.25 0 0 0 0 8.5m0 1.5a5.73 5.73 0 0 0 3.501-1.188l2.719 2.718a.75.75 0 1 0 1.06-1.06l-2.718-2.719A5.75 5.75 0 1 0 6.75 12.5m.75-7.75a.75.75 0 0 0-1.5 0V6H4.75a.75.75 0 0 0 0 1.5H6v1.25a.75.75 0 0 0 1.5 0V7.5h1.25a.75.75 0 0 0 0-1.5H7.5z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" /></svg>
        </x-jds::number-field.increment-button>
    </x-jds::number-field.group>
    <x-jds::description>Custom icon children</x-jds::description>
</x-jds::number-field>
