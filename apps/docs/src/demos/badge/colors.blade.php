<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1rem 1.5rem;">
    @foreach (['default', 'accent', 'success', 'warning', 'danger'] as $color)
        <x-jds::badge.anchor>
            <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" width="40" height="40" alt="" style="border-radius: 50%; object-fit: cover;" />
            <x-jds::badge :color="$color" size="sm" role="img" :aria-label="ucfirst($color)" />
        </x-jds::badge.anchor>
    @endforeach
</div>
