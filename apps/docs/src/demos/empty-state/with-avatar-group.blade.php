<x-jds::empty-state style="width:min(100%, 420px)">
    <x-jds::empty-state.header>
        <x-jds::empty-state.media>
            <x-jds::avatar-group overlap="ring" aria-hidden="true">
                @foreach ([['John Doe', 'blue', 'JD'], ['Kate Wilson', 'green', 'KW'], ['Emily Chen', 'purple', 'EC']] as [$name, $image, $initials])
                    <x-jds::avatar>
                        <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$image.'.jpg'" :alt="$name" />
                        <x-jds::avatar.fallback style="--avatar-fallback-foreground:var(--foreground)">{{ $initials }}</x-jds::avatar.fallback>
                    </x-jds::avatar>
                @endforeach
            </x-jds::avatar-group>
        </x-jds::empty-state.media>
        <x-jds::empty-state.title>No Team Members</x-jds::empty-state.title>
        <x-jds::empty-state.description>Invite teammates to work on this project with you.</x-jds::empty-state.description>
    </x-jds::empty-state.header>
    <x-jds::empty-state.content>
        <x-jds::button size="sm" variant="primary">
            {{-- plus: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" clip-rule="evenodd"></path></svg>
            Invite Members
        </x-jds::button>
    </x-jds::empty-state.content>
</x-jds::empty-state>
