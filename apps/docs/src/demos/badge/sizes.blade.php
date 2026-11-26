<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1rem 1.5rem;">
    @foreach (['sm' => 32, 'md' => 40, 'lg' => 48] as $size => $imageSize)
        <x-jds::badge.anchor>
            <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" width="{{ $imageSize }}" height="{{ $imageSize }}" alt="" style="border-radius: 50%; object-fit: cover;" />
            <x-jds::badge color="danger" :size="$size">5</x-jds::badge>
        </x-jds::badge.anchor>
    @endforeach
</div>
