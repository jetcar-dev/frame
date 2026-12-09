<div class="link-decoration-examples">
    <div>
        <p>Default hover underline</p>
        <x-jds::link href="#">
            Hover to see the underline <x-jds::link.icon />
        </x-jds::link>
    </div>
    <div>
        <p>Always visible underline</p>
        <x-jds::link href="#" style="text-decoration-line: underline;">
            Underline always visible <x-jds::link.icon />
        </x-jds::link>
    </div>
    <div>
        <p>No underline</p>
        <x-jds::link href="#" style="text-decoration-line: none;">
            Link without any underline <x-jds::link.icon />
        </x-jds::link>
    </div>
    <div>
        <p>Changing the underline offset</p>
        <div class="link-offsets">
            @foreach ([1, 2, 3, 4] as $offset)
                <x-jds::link href="#" style="text-underline-offset: {{ $offset }}px;">
                    Offset {{ $offset }} ({{ $offset }}px space) <x-jds::link.icon />
                </x-jds::link>
            @endforeach
        </div>
    </div>
</div>

<style>
    .link-decoration-examples, .link-decoration-examples > div, .link-offsets {
        display: flex;
        flex-direction: column;
    }
    .link-decoration-examples { gap: 1.5rem; }
    .link-decoration-examples > div { gap: .5rem; }
    .link-offsets { gap: .75rem; }
    .link-decoration-examples p { margin: 0; color: var(--jds-muted); font-size: .875rem; font-weight: 500; line-height: 1.25rem; }
</style>
