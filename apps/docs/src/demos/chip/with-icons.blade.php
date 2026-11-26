{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT. --}}
<div style="display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;">
    <x-jds::chip>
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="6" height="16" fill="none" viewBox="0 0 16 16">
            <path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path>
        </svg>
        <x-jds::chip.label>Information</x-jds::chip.label>
    </x-jds::chip>
    <x-jds::chip color="success">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
            <path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" clip-rule="evenodd"></path>
        </svg>
        <x-jds::chip.label>Completed</x-jds::chip.label>
    </x-jds::chip>
    <x-jds::chip color="warning">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
            <path fill="currentColor" fill-rule="evenodd" d="M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0M8.75 4.5a.75.75 0 0 0-1.5 0V8a.75.75 0 0 0 .3.6l2 1.5a.75.75 0 1 0 .9-1.2l-1.7-1.275z" clip-rule="evenodd"></path>
        </svg>
        <x-jds::chip.label>Pending</x-jds::chip.label>
    </x-jds::chip>
    <x-jds::chip color="danger">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
            <path fill="currentColor" fill-rule="evenodd" d="M3.47 3.47a.75.75 0 0 1 1.06 0L8 6.94l3.47-3.47a.75.75 0 1 1 1.06 1.06L9.06 8l3.47 3.47a.75.75 0 1 1-1.06 1.06L8 9.06l-3.47 3.47a.75.75 0 0 1-1.06-1.06L6.94 8 3.47 4.53a.75.75 0 0 1 0-1.06" clip-rule="evenodd"></path>
        </svg>
        <x-jds::chip.label>Failed</x-jds::chip.label>
    </x-jds::chip>
    <x-jds::chip color="accent">
        <x-jds::chip.label>Label</x-jds::chip.label>
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
            <path fill="currentColor" fill-rule="evenodd" d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06" clip-rule="evenodd"></path>
        </svg>
    </x-jds::chip>
</div>
