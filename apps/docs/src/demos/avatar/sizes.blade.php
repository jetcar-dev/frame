<div style="display: flex; align-items: center; gap: 1rem;">
    @foreach (['sm', 'md', 'lg'] as $index => $size)
        <x-jds::avatar :size="$size">
            <x-jds::avatar.image src="/images/avatar/portrait-{{ $index + 2 }}.webp" alt="{{ strtoupper($size) }} Avatar" />
            <x-jds::avatar.fallback>{{ strtoupper($size) }}</x-jds::avatar.fallback>
        </x-jds::avatar>
    @endforeach
</div>
