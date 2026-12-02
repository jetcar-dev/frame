{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<x-jds::dropdown>
    <x-jds::dropdown.trigger aria-label="User menu" style="border-radius: 50%;">
        <x-jds::avatar>
            <x-jds::avatar.image src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/orange.jpg" alt="Junior Garcia" />
            <x-jds::avatar.fallback :delay-ms="600">JD</x-jds::avatar.fallback>
        </x-jds::avatar>
    </x-jds::dropdown.trigger>
    <x-jds::dropdown.popover>
        <div class="dropdown-profile">
            <x-jds::avatar size="sm">
                <x-jds::avatar.image src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/orange.jpg" alt="Jane" />
                <x-jds::avatar.fallback :delay-ms="600">JD</x-jds::avatar.fallback>
            </x-jds::avatar>
            <div>
                <p class="dropdown-profile__name">Jane Doe</p>
                <p class="dropdown-profile__email">jane@example.com</p>
            </div>
        </div>
        <x-jds::dropdown.menu>
            <x-jds::dropdown.item id="dashboard">
                <x-jds::label>Dashboard</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="profile">
                <x-jds::label>Profile</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="settings" class="dropdown-profile-action">
                <x-jds::label>Settings</x-jds::label>
                <svg aria-hidden="true" style="color: var(--muted);" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M7.199 2H8.8a.2.2 0 0 1 .2.2c0 1.808 1.958 2.939 3.524 2.034a.2.2 0 0 1 .271.073l.802 1.388a.2.2 0 0 1-.073.272c-1.566.904-1.566 3.164 0 4.069a.2.2 0 0 1 .073.271l-.802 1.388a.2.2 0 0 1-.271.073C10.958 10.863 9 11.993 9 13.8a.2.2 0 0 1-.199.2H7.2a.2.2 0 0 1-.2-.2c0-1.808-1.958-2.938-3.524-2.034a.2.2 0 0 1-.272-.073l-.8-1.388a.2.2 0 0 1 .072-.271c1.566-.905 1.566-3.165 0-4.07a.2.2 0 0 1-.073-.27l.801-1.389a.2.2 0 0 1 .272-.072C5.042 5.138 7 4.007 7 2.199c0-.11.089-.199.199-.199M5.5 2.2c0-.94.76-1.7 1.699-1.7H8.8c.94 0 1.7.76 1.7 1.7a.85.85 0 0 0 1.274.735 1.7 1.7 0 0 1 2.32.622l.802 1.388c.469.813.19 1.851-.622 2.32a.85.85 0 0 0 0 1.472 1.7 1.7 0 0 1 .622 2.32l-.802 1.388a1.7 1.7 0 0 1-2.32.622.85.85 0 0 0-1.274.735c0 .939-.76 1.7-1.699 1.7H7.2a1.7 1.7 0 0 1-1.699-1.7.85.85 0 0 0-1.274-.735 1.7 1.7 0 0 1-2.32-.622l-.802-1.388a1.7 1.7 0 0 1 .622-2.32.85.85 0 0 0 0-1.471 1.7 1.7 0 0 1-.622-2.32l.801-1.389a1.7 1.7 0 0 1 2.32-.622A.85.85 0 0 0 5.5 2.2m4 5.8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0M11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0" clip-rule="evenodd" /></svg>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="new-project" text-value="New project" class="dropdown-profile-action">
                <x-jds::label>Create Team</x-jds::label>
                <svg aria-hidden="true" style="color: var(--muted);" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5.5 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3m0 1.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-3.029 2.886c-.777.54-.971 1.063-.971 1.306 0 .446.362.808.808.808h6.384a.81.81 0 0 0 .808-.808c0-.244-.194-.767-.971-1.306C7.792 9.875 6.719 9.5 5.5 9.5s-2.292.375-3.029.886M0 11.692C0 9.846 2.475 8 5.5 8c1.18 0 2.278.281 3.177.734A5.67 5.67 0 0 1 11.5 8c2.475 0 4.5 1.538 4.5 3.077A1.923 1.923 0 0 1 14.077 13h-3.483c-.416.604-1.113 1-1.902 1H2.308A2.31 2.31 0 0 1 0 11.692m10.991-.192h3.086c.234 0 .423-.19.423-.423 0-.103-.096-.472-.688-.89-.554-.393-1.375-.687-2.312-.687-.517 0-.999.09-1.42.236.526.534.854 1.146.911 1.764M12.5 5a1 1 0 1 1-2 0 1 1 0 0 1 2 0M14 5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" clip-rule="evenodd" /></svg>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="logout" text-value="Logout" variant="danger" class="dropdown-profile-action">
                <x-jds::label>Log Out</x-jds::label>
                <svg aria-hidden="true" style="color: var(--danger);" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M14.78 7.47a.75.75 0 0 1 0 1.06l-2.5 2.5a.75.75 0 1 1-1.06-1.06l1.22-1.22H4.75a.75.75 0 0 1 0-1.5h7.69l-1.22-1.22a.75.75 0 0 1 1.06-1.06zM9.5 4.25a.75.75 0 0 1-1.5 0V4a1.5 1.5 0 0 0-1.5-1.5H4A1.5 1.5 0 0 0 2.5 4v8A1.5 1.5 0 0 0 4 13.5h2.5A1.5 1.5 0 0 0 8 12v-.25a.75.75 0 0 1 1.5 0V12a3 3 0 0 1-3 3H4a3 3 0 0 1-3-3V4a3 3 0 0 1 3-3h2.5a3 3 0 0 1 3 3z" clip-rule="evenodd" /></svg>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<style>
    .dropdown-profile {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .75rem .75rem .25rem;
    }
    .dropdown-profile__name {
        margin: 0;
        font-weight: 500;
    }
    .dropdown-profile__email {
        margin: 0;
        color: var(--muted);
        font-size: .75rem;
        line-height: 1;
    }
    .dropdown-profile-action {
        justify-content: space-between;
    }
</style>
