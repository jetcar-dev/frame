<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1rem 1.5rem;">
    @foreach (['5', 'New', '99+'] as $content)
        <x-jds::badge.anchor>
            <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" width="40" height="40" alt="" style="border-radius: 50%; object-fit: cover;" />
            <x-jds::badge color="danger" size="sm">{{ $content }}</x-jds::badge>
        </x-jds::badge.anchor>
    @endforeach
    <x-jds::badge.anchor>
        <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" width="40" height="40" alt="" style="border-radius: 50%; object-fit: cover;" />
        <x-jds::badge color="accent" size="sm" role="img" aria-label="Notifications">
            <svg width="10" height="10" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M6 13.5a2 2 0 0 0 4 0M4 6a4 4 0 1 1 8 0c0 2 .6 3.3 1.5 4.5h-11C3.4 9.3 4 8 4 6Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </x-jds::badge>
    </x-jds::badge.anchor>
</div>
