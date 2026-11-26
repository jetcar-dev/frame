{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT. --}}
<div style="display: flex; flex-direction: column; gap: 1rem;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;">
        <x-jds::chip variant="primary">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="6" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Default</x-jds::chip.label>
        </x-jds::chip>
        <x-jds::chip color="success" variant="primary">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="6" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Active</x-jds::chip.label>
        </x-jds::chip>
        <x-jds::chip color="warning" variant="primary">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="6" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Pending</x-jds::chip.label>
        </x-jds::chip>
        <x-jds::chip color="danger" variant="primary">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="6" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Inactive</x-jds::chip.label>
        </x-jds::chip>
    </div>
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;">
        <x-jds::chip>
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M8 13.5a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m1-9.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-.25 3a.75.75 0 0 0-1.5 0V11a.75.75 0 0 0 1.5 0z" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>New Feature</x-jds::chip.label>
        </x-jds::chip>
        <x-jds::chip color="success">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M13.488 3.43a.75.75 0 0 1 .081 1.058l-6 7a.75.75 0 0 1-1.1.042l-3.5-3.5A.75.75 0 0 1 4.03 6.97l2.928 2.927 5.473-6.385a.75.75 0 0 1 1.057-.081" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Available</x-jds::chip.label>
        </x-jds::chip>
        <x-jds::chip color="warning">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M7.134 2.994 2.217 11.5a1 1 0 0 0 .866 1.5h9.834a1 1 0 0 0 .866-1.5L8.866 2.993a1 1 0 0 0-1.732 0m3.03-.75c-.962-1.665-3.366-1.665-4.329 0L.918 10.749c-.963 1.666.24 3.751 2.165 3.751h9.834c1.925 0 3.128-2.085 2.164-3.751zM8 5a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-1.5 0v-2A.75.75 0 0 1 8 5m1 5.75a1 1 0 1 1-2 0 1 1 0 0 1 2 0" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Beta</x-jds::chip.label>
        </x-jds::chip>
        <x-jds::chip color="danger">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="16" fill="none" viewBox="0 0 16 16">
                <path fill="currentColor" fill-rule="evenodd" d="M11.323 12.383a5.5 5.5 0 0 1-7.706-7.706zm1.06-1.06L4.677 3.617a5.5 5.5 0 0 1 7.706 7.706M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" clip-rule="evenodd"></path>
            </svg>
            <x-jds::chip.label>Deprecated</x-jds::chip.label>
        </x-jds::chip>
    </div>
</div>
