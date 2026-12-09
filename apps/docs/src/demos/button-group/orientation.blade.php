{{-- Icons from @gravity-ui/icons (MIT). See LICENSE in this directory. --}}
@php($icons = [
    'Align left' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 7a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5zM2 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 2 6.25',
    'Align center' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 7a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm2 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5zM4 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 4 6.25',
    'Align right' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zM6 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 6 6.25M2.75 9a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm4 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5z',
    'Justify' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zM2 6.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 6.25M2.75 9a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 3.5a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5z',
])

<div style="display: flex; align-items: flex-start; gap: min(2rem, 6vw);">
    @foreach (['horizontal', 'vertical'] as $orientation)
        <div style="display: grid; gap: .5rem;">
            <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">{{ ucfirst($orientation) }}</span>
            <x-jds::button-group :orientation="$orientation" variant="tertiary" :aria-label="ucfirst($orientation)">
                @foreach ($icons as $label => $path)
                    <x-jds::button is-icon-only :aria-label="$label">
                        @unless ($loop->first)<x-jds::button-group.separator />@endunless
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $path }}" /></svg>
                    </x-jds::button>
                @endforeach
            </x-jds::button-group>
        </div>
    @endforeach
</div>
