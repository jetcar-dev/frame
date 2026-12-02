<x-jds::sheet placement="right">
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Edit Profile</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content style="width:min(400px, 96vw)">
            <x-jds::sheet.dialog>
                <x-jds::sheet.close-trigger />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Edit Profile</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <form style="display:flex; flex-direction:column; gap:16px">
                        <x-jds::text-field style="width:100%">
                            <x-jds::label for="sheet-profile-name">Name</x-jds::label>
                            <x-jds::input id="sheet-profile-name" name="name" placeholder="Enter your name" variant="secondary" />
                        </x-jds::text-field>
                        <x-jds::text-field style="width:100%">
                            <x-jds::label for="sheet-profile-email">Email</x-jds::label>
                            <x-jds::input id="sheet-profile-email" name="email" type="email" placeholder="Enter your email" variant="secondary" />
                        </x-jds::text-field>
                        <x-jds::text-field style="width:100%">
                            <x-jds::label for="sheet-profile-bio">Bio</x-jds::label>
                            <x-jds::input id="sheet-profile-bio" name="bio" placeholder="Tell us about yourself" variant="secondary" />
                        </x-jds::text-field>
                    </form>
                </x-jds::sheet.body>
                <x-jds::sheet.footer>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Cancel</x-jds::button>
                    </x-jds::sheet.close>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Save Changes</x-jds::button>
                    </x-jds::sheet.close>
                </x-jds::sheet.footer>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
