<x-jds::empty-state style="width:min(100%, 420px)">
    <x-jds::empty-state.header>
        <x-jds::empty-state.media>
            <x-jds::avatar style="--avatar-size:3rem" aria-hidden="true">
                <x-jds::avatar.image src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/blue.jpg" alt="John Doe" />
                <x-jds::avatar.fallback style="--avatar-fallback-foreground:var(--foreground)">JD</x-jds::avatar.fallback>
            </x-jds::avatar>
        </x-jds::empty-state.media>
        <x-jds::empty-state.title>User Offline</x-jds::empty-state.title>
        <x-jds::empty-state.description>They aren't online right now. Leave a message or check back later.</x-jds::empty-state.description>
    </x-jds::empty-state.header>
    <x-jds::empty-state.content>
        <x-jds::button variant="secondary">Leave Message</x-jds::button>
    </x-jds::empty-state.content>
</x-jds::empty-state>
