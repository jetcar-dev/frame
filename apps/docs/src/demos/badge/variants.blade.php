<div style="display: flex; flex-direction: column; gap: 2rem;">
    @foreach (['primary', 'secondary', 'soft'] as $variant)
        <section style="display: flex; flex-direction: column; gap: 1rem;">
            <h3 style="margin: 0; color: var(--muted); font-size: .875rem; font-weight: 600; line-height: 1.25rem; text-transform: capitalize;">{{ $variant }}</h3>
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1rem 1.5rem;">
                @foreach (['accent', 'default', 'success', 'warning', 'danger'] as $color)
                    <x-jds::badge.anchor>
                        <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" width="40" height="40" alt="" style="border-radius: 50%; object-fit: cover;" />
                        <x-jds::badge :color="$color" :variant="$variant" size="sm">5</x-jds::badge>
                    </x-jds::badge.anchor>
                @endforeach
            </div>
        </section>
        @unless ($loop->last)
            <x-jds::separator />
        @endunless
    @endforeach
</div>
