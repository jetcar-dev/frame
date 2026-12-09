{{-- Icons from @gravity-ui/icons (MIT). See LICENSE in this directory. --}}
@php
    $icons = [
        'down' => 'M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06',
        'left' => 'M10.53 2.97a.75.75 0 0 1 0 1.06L6.56 8l3.97 3.97a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 0 1 1.06 0',
        'right' => 'M5.47 13.03a.75.75 0 0 1 0-1.06L9.44 8 5.47 4.03a.75.75 0 0 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0',
        'fork' => 'M3.504 5.897a2.751 2.751 0 1 1 1.503-.002A1.5 1.5 0 0 0 6.5 7.25h3a1.5 1.5 0 0 0 1.493-1.355 2.751 2.751 0 1 1 1.503.002A3 3 0 0 1 9.5 8.75h-.75v1.354a2.751 2.751 0 1 1-1.5 0V8.75H6.5a3 3 0 0 1-2.996-2.853M3 3.25a1.25 1.25 0 1 1 2.5 0 1.25 1.25 0 0 1-2.5 0m3.75 9.5a1.25 1.25 0 1 1 2.5 0 1.25 1.25 0 0 1-2.5 0m3.75-9.5a1.25 1.25 0 1 1 2.5 0 1.25 1.25 0 0 1-2.5 0',
        'qr' => 'M8.75 2.25a.75.75 0 0 0-1.5 0v5h-5a.75.75 0 0 0 0 1.5h5.5a1 1 0 0 0 1-1zM7.25 11a1 1 0 0 1 1-1H11a.75.75 0 0 1 0 1.5H8.75v2.25a.75.75 0 0 1-1.5 0zM13 13h-2.25a.75.75 0 0 0 0 1.5h2.75a1 1 0 0 0 1-1V8.25a1 1 0 0 0-1-1h-2.75a.75.75 0 0 0 0 1.5H13zM3 4.5V3h1.5v1.5zm-1.5-2a1 1 0 0 1 1-1H5a1 1 0 0 1 1 1V5a1 1 0 0 1-1 1H2.5a1 1 0 0 1-1-1zm1.5 9V13h1.5v-1.5zM2.5 10a1 1 0 0 0-1 1v2.5a1 1 0 0 0 1 1H5a1 1 0 0 0 1-1V11a1 1 0 0 0-1-1zm9-5.5V3H13v1.5zm-1.5-2a1 1 0 0 1 1-1h2.5a1 1 0 0 1 1 1V5a1 1 0 0 1-1 1H11a1 1 0 0 1-1-1z',
        'up' => 'm4 7 2.94-5.041a1.932 1.932 0 0 1 3.56 1.378L10.25 4.5 9.93 6h2.94a2 2 0 0 1 1.927 2.535l-.879 3.162A4 4 0 0 1 9.596 14.6L4.5 14zm5.771 6.11-3.863-.455-.379-5.3 2.708-4.64a.432.432 0 0 1 .796.308l-.571 2.663L8.073 7.5h4.796a.5.5 0 0 1 .482.634l-.879 3.162a2.5 2.5 0 0 1-2.7 1.814M2.748 7.447a.75.75 0 1 0-1.496.106l.5 7a.75.75 0 0 0 1.496-.106z',
        'dislike' => 'm12 9-2.94 5.041a1.932 1.932 0 0 1-3.56-1.378l.25-1.163.321-1.5h-2.94a2 2 0 0 1-1.927-2.535l.879-3.162A4 4 0 0 1 6.404 1.4L11.5 2zM6.229 2.89l3.863.455.379 5.3-2.708 4.64a.432.432 0 0 1-.796-.308l.571-2.663.389-1.814H3.13a.5.5 0 0 1-.482-.634l.879-3.162a2.5 2.5 0 0 1 2.7-1.814m7.023 5.663a.75.75 0 1 0 1.496-.106l-.5-7a.75.75 0 0 0-1.496.106z',
        'star' => 'm9.194 5 .351.873.94.064 3.197.217-2.46 2.055-.722.603.23.914.782 3.108-2.714-1.704L8 10.629l-.798.5-2.714 1.705.782-3.108.23-.914-.723-.603-2.46-2.055 3.198-.217.94-.064.35-.874L8 2.025zm-7.723-.292 3.943-.268L6.886.773C7.29-.231 8.71-.231 9.114.773l1.472 3.667 3.943.268c1.08.073 1.518 1.424.688 2.118L12.185 9.36l.964 3.832c.264 1.05-.886 1.884-1.802 1.31L8 12.4l-3.347 2.101c-.916.575-2.066-.26-1.802-1.309l.964-3.832L.783 6.826c-.83-.694-.391-2.045.688-2.118',
        'pin' => 'M10.5 2.255v-.01c.003-.03.013-.157-.361-.35C9.703 1.668 8.967 1.5 8 1.5s-1.703.169-2.138.394c-.375.194-.365.32-.362.351v.01c-.003.03-.013.157.362.35C6.297 2.832 7.033 3 8 3s1.703-.169 2.139-.394c.374-.194.364-.32.361-.351M8 4.5c.506 0 .99-.04 1.436-.118l.84 2.352.253.707.717.221c.648.2 1.055.44 1.277.65.192.18.227.31.227.438 0 .14-.055.488-.937.878-.869.384-2.2.622-3.813.622s-2.944-.238-3.813-.622c-.882-.39-.937-.738-.937-.878 0-.128.035-.259.227-.439.222-.209.629-.448 1.277-.649l.717-.221.253-.707.84-2.352c.445.079.93.118 1.436.118m4-2.25c0 .738-.433 1.294-1.136 1.669l.825 2.31c1.553.48 2.561 1.32 2.561 2.52 0 1.854-2.402 2.848-5.5 2.985V15a.75.75 0 0 1-1.5 0v-3.266c-3.098-.136-5.5-1.131-5.5-2.984 0-1.2 1.008-2.04 2.561-2.52l.825-2.311C4.433 3.544 4 2.988 4 2.25 4 .75 5.79 0 8 0s4 .75 4 2.25',
        'photo' => 'M11.5 3h-7A1.5 1.5 0 0 0 3 4.5v5.027l.962-.7a1.75 1.75 0 0 1 2.079.016l.928.696 2.368-2.03a1.75 1.75 0 0 1 2.325.043L13 8.787V4.5A1.5 1.5 0 0 0 11.5 3m3 7.498V4.5a3 3 0 0 0-3-3h-7a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3zm-1.5.33-2.355-2.174a.25.25 0 0 0-.332-.006L7.488 11.07l-.457.392-.481-.361-1.41-1.057a.25.25 0 0 0-.296-.002L3 11.381v.119A1.5 1.5 0 0 0 4.5 13h7a1.5 1.5 0 0 0 1.5-1.5zM7.5 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0',
        'video' => 'M3 4.5h5.5A1.5 1.5 0 0 1 10 6v4a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 10V6A1.5 1.5 0 0 1 3 4.5m8.452 6.037A3 3 0 0 1 8.5 13H3a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3h5.5a3 3 0 0 1 2.952 2.463l1.554-1.11A1.893 1.893 0 0 1 16 5.893v4.214a1.893 1.893 0 0 1-2.994 1.54zm.048-1.809 2.378 1.699a.393.393 0 0 0 .622-.32V5.893a.393.393 0 0 0-.622-.32L11.5 7.272z',
        'more' => 'M3 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0',
    ];
    $alignments = [
        'Align left' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 7a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5zM2 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 2 6.25',
        'Align center' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 7a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm2 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5zM4 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 4 6.25',
        'Align right' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zM6 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 6 6.25M2.75 9a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm4 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5z',
        'Justify' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zM2 6.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 6.25M2.75 9a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 3.5a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5z',
    ];
@endphp

<div style="display: flex; min-width: 0; flex-direction: column; align-items: flex-start; gap: 1.5rem;">
    <x-jds::button-group aria-label="Merge actions">
        <x-jds::button>Merge pull request</x-jds::button>
        <x-jds::button is-icon-only class="merge-options-toggle" aria-label="Merge options" popovertarget="merge-options">
            <x-jds::button-group.separator />
            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $icons['down'] }}" /></svg>
        </x-jds::button>
    </x-jds::button-group>
    <div id="merge-options" class="merge-options" popover="auto" role="group" aria-label="Merge options">
        <button type="button" autofocus popovertarget="merge-options" popovertargetaction="hide">
            <strong>Create a merge commit</strong>
            <small>Keep the branch's commits and add them to the base branch.</small>
        </button>
        <button type="button" popovertarget="merge-options" popovertargetaction="hide">
            <strong>Squash and merge</strong>
            <small>Combine the branch's 14 commits into one on the base branch.</small>
        </button>
        <button type="button" popovertarget="merge-options" popovertargetaction="hide">
            <strong>Rebase and merge</strong>
            <small>Replay the branch's 14 commits on the base branch.</small>
        </button>
    </div>

    <div style="display: flex; flex-wrap: wrap; column-gap: .5rem; row-gap: 1rem;">
        @foreach ([
            ['Fork', 'fork', '24', 'More fork options', 'down'],
            ['', 'qr', '', 'Scan to pay', ''],
            ['2.4K', 'up', '', 'Dislike', 'dislike'],
            ['Star', 'star', '', 'Star count', ''],
            ['Pinned', 'pin', '', 'More pin options', 'down'],
        ] as [$text, $icon, $count, $nextLabel, $nextIcon])
            <x-jds::button-group variant="tertiary" :aria-label="$text ?: 'Payment actions'">
                <x-jds::button :is-icon-only="$text === ''" :aria-label="$text === '' ? 'Show QR code' : null">
                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true" @if (in_array($icon, ['fork', 'star'], true)) style="width: .875rem; height: .875rem;" @endif><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $icons[$icon] }}" /></svg>
                    @if ($text === '2.4K')
                        <span style="font-size: .75rem; font-weight: 600;">{{ $text }}</span>
                    @else
                        {{ $text }}
                    @endif
                    @if ($count)
                        <x-jds::chip color="accent" size="sm" variant="soft">{{ $count }}</x-jds::chip>
                    @endif
                </x-jds::button>
                <x-jds::button
                    :is-icon-only="$nextIcon !== ''"
                    :aria-label="$nextIcon !== '' || $nextLabel === 'Star count' ? $nextLabel : null"
                    :style="$nextLabel === 'Star count' ? 'padding-inline: .5rem;' : ''"
                >
                    <x-jds::button-group.separator />
                    @if ($nextIcon)
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $icons[$nextIcon] }}" /></svg>
                    @elseif ($nextLabel === 'Star count')
                        <x-jds::chip color="accent" size="sm" variant="soft">104</x-jds::chip>
                    @else
                        {{ $nextLabel }}
                    @endif
                </x-jds::button>
            </x-jds::button-group>
        @endforeach
    </div>

    <x-jds::button-group variant="tertiary" aria-label="Pagination">
        <x-jds::button>
            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $icons['left'] }}" /></svg>
            Previous
        </x-jds::button>
        <x-jds::button>
            <x-jds::button-group.separator />
            Next
            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $icons['right'] }}" /></svg>
        </x-jds::button>
    </x-jds::button-group>

    <x-jds::button-group variant="tertiary" aria-label="Media">
        @foreach ([['Photos', 'photo'], ['Videos', 'video'], ['More media options', 'more']] as [$label, $icon])
            <x-jds::button :is-icon-only="$loop->last" :aria-label="$loop->last ? $label : null">
                @unless ($loop->first)<x-jds::button-group.separator />@endunless
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $icons[$icon] }}" /></svg>
                @unless ($loop->last){{ $label }}@endunless
            </x-jds::button>
        @endforeach
    </x-jds::button-group>

    <x-jds::button-group variant="tertiary" aria-label="Text alignment">
        @foreach (['Left', 'Center', 'Right'] as $label)
            <x-jds::button>
                @unless ($loop->first)<x-jds::button-group.separator />@endunless
                {{ $label }}
            </x-jds::button>
        @endforeach
    </x-jds::button-group>

    <x-jds::button-group variant="tertiary" aria-label="Alignment shortcuts">
        @foreach ($alignments as $label => $path)
            <x-jds::button is-icon-only :aria-label="$label">
                @unless ($loop->first)<x-jds::button-group.separator />@endunless
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $path }}" /></svg>
            </x-jds::button>
        @endforeach
    </x-jds::button-group>
</div>

<style>
    .merge-options {
        --options-width: min(18.125rem, calc(100% - 2rem));

        box-sizing: border-box;
        width: var(--options-width);
        max-height: calc(100% - 2rem);
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: .375rem;
        border: 1px solid var(--jds-border);
        border-radius: calc(var(--jds-radius) * 2 + var(--jds-spacing) * 1.5);
        background: var(--jds-overlay, var(--jds-surface));
        color: var(--jds-overlay-foreground, var(--jds-surface-foreground));
        box-shadow: var(--jds-overlay-shadow, var(--jds-surface-shadow));
    }

    @supports (top: anchor(bottom)) {
        .merge-options-toggle { anchor-name: --merge-toggle; }

        .merge-options {
            position-anchor: --merge-toggle;
            inset: auto;
            top: calc(anchor(bottom) + .25rem);
            right: clamp(1rem, anchor(right), calc(100% - var(--options-width) - 1rem));
            margin: 0;
        }
    }

    .merge-options button {
        display: grid;
        gap: .25rem;
        width: 100%;
        padding: .375rem .625rem;
        border: 0;
        border-radius: var(--jds-radius);
        background: transparent;
        color: inherit;
        font: inherit;
        text-align: start;
        cursor: pointer;
    }

    .merge-options button:is(:hover, :focus-visible) { background: var(--jds-default); }
    .merge-options strong { font-size: .875rem; line-height: 1.25rem; font-weight: 500; }
    .merge-options small { color: var(--jds-muted); font-size: .75rem; line-height: 1rem; }
</style>
