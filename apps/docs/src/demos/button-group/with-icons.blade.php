{{-- Icons from @gravity-ui/icons (MIT). See LICENSE in this directory. --}}
@php($icons = [
    'Search' => 'M9.208 12.346c-.485 1-.953 1.154-1.208 1.154s-.723-.154-1.208-1.154c-.372-.768-.647-1.858-.749-3.187a21 21 0 0 0 3.914 0c-.102 1.329-.377 2.419-.75 3.187m.788-4.699C9.358 7.714 8.69 7.75 8 7.75s-1.358-.036-1.996-.103c.037-1.696.343-3.075.788-3.993C7.277 2.654 7.745 2.5 8 2.5s.723.154 1.208 1.154c.445.918.75 2.297.788 3.993m1.478 1.306c-.085 1.516-.375 2.848-.836 3.874a5.5 5.5 0 0 0 2.843-4.364c-.621.199-1.295.364-2.007.49m1.918-2.043c-.572.204-1.21.379-1.901.514-.056-1.671-.354-3.14-.853-4.251a5.5 5.5 0 0 1 2.754 3.737m-8.883.514c.056-1.671.354-3.14.853-4.251A5.5 5.5 0 0 0 2.608 6.91c.572.204 1.21.379 1.901.514M2.52 8.463a5.5 5.5 0 0 0 2.843 4.364c-.46-1.026-.75-2.358-.836-3.874a15.5 15.5 0 0 1-2.007-.49M15 8A7 7 0 1 0 1 8a7 7 0 0 0 14 0',
    'Add' => 'M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75',
    'Delete' => 'M9 2H7a.5.5 0 0 0-.5.5V3h3v-.5A.5.5 0 0 0 9 2m2 1v-.5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2V3H2.251a.75.75 0 0 0 0 1.5h.312l.317 7.625A3 3 0 0 0 5.878 15h4.245a3 3 0 0 0 2.997-2.875l.318-7.625h.312a.75.75 0 0 0 0-1.5zm.936 1.5H4.064l.315 7.562A1.5 1.5 0 0 0 5.878 13.5h4.245a1.5 1.5 0 0 0 1.498-1.438zm-6.186 2v5a.75.75 0 0 0 1.5 0v-5a.75.75 0 0 0-1.5 0m3.75-.75a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75',
])

<div class="icon-group-examples" style="display: grid; gap: 1.5rem;">
    @foreach (['With icons' => false, 'Icon only buttons' => true] as $name => $iconOnly)
        <div style="display: grid; justify-items: start; gap: .5rem;">
            <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">{{ $name }}</span>
            <x-jds::button-group :variant="$iconOnly ? 'tertiary' : 'secondary'" :aria-label="$name">
                @foreach ($icons as $label => $path)
                    <x-jds::button :is-icon-only="$iconOnly" :aria-label="$iconOnly ? $label : null">
                        @unless ($loop->first)<x-jds::button-group.separator />@endunless
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $path }}" /></svg>
                        @unless ($iconOnly){{ $label }}@endunless
                    </x-jds::button>
                @endforeach
            </x-jds::button-group>
        </div>
    @endforeach
</div>

<style>
    @media (width < 21rem) {
        .icon-group-examples .jds-button:not(.jds-button--icon-only) {
            gap: .25rem;
            padding-inline: .5rem;
        }
    }
</style>
