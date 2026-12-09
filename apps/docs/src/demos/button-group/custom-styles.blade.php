{{-- Icons from @gravity-ui/icons (MIT). See LICENSE in this directory. --}}
<div class="merge-example">
    <x-jds::button-group class="merge-actions" aria-label="Merge actions">
        <x-jds::button>Merge pull request</x-jds::button>
        <x-jds::button is-icon-only class="merge-options-toggle" aria-label="Merge options" popovertarget="merge-options">
            <x-jds::button-group.separator />
            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06" />
            </svg>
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
</div>

<style>
    .merge-actions > .jds-button {
        --button-group-radius: 0;
        --jds-button-bg: #08872b;
        --jds-button-bg-hover: #0fbf3e;
    }

    .merge-example:has(.merge-options:popover-open) { padding-block-end: 14rem; }

    .merge-options {
        --options-width: min(18.125rem, calc(100% - 2rem));

        box-sizing: border-box;
        width: var(--options-width);
        max-height: calc(100% - 2rem);
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: .375rem;
        border: 1px solid var(--jds-border);
        border-radius: 0;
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
        border-radius: 0;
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
