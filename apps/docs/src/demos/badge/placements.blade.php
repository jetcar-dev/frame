<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1rem 2rem;">
    @foreach (['top-right', 'top-left', 'bottom-right', 'bottom-left'] as $placement)
        <div style="display: flex; flex-direction: column; align-items: center; gap: .5rem;">
            <x-jds::badge.anchor>
                <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" width="40" height="40" alt="" style="border-radius: 50%; object-fit: cover;" />
                <x-jds::badge color="accent" :placement="$placement" size="sm" aria-hidden="true" />
            </x-jds::badge.anchor>
            <span style="color: var(--muted); font-size: .75rem; line-height: 1rem;">{{ $placement }}</span>
        </div>
    @endforeach
</div>
