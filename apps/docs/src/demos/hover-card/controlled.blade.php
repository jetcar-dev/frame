<div>
    <div style="display: flex; align-items: center; gap: .5rem; margin-bottom: 1rem;">
        <x-jds::button id="hover-card-toggle" size="sm" variant="outline" aria-controls="controlled-hover-card" aria-expanded="false">Open HoverCard</x-jds::button>
        <output style="font-size: .8125rem; opacity: .6;">State: <strong id="hover-card-status">closed</strong></output>
    </div>
    <p style="margin: 0; font-size: .875rem; line-height: 2rem;">This card is controlled:
        <x-jds::hover-card id="controlled-hover-card" :is-open="false">
            <x-jds::hover-card.trigger>
                <x-jds::link href="https://github.com/jetcar-dev/frame" target="_blank" rel="noreferrer">@frame</x-jds::link>
            </x-jds::hover-card.trigger>
            <x-jds::hover-card.content id="controlled-profile-preview" aria-label="Frame 프로필 미리보기">
                <x-jds::hover-card.arrow />
                <span style="display: grid; width: 17.75rem; max-width: 100%; gap: .75rem; font-size: .875rem; line-height: 1.25rem;">
                    <span style="display: flex; align-items: center; gap: .75rem;">
                        <x-jds::avatar size="sm" aria-hidden="true"><x-jds::avatar.image src="/jet-logo.svg" /><x-jds::avatar.fallback>F</x-jds::avatar.fallback></x-jds::avatar>
                        <span style="display: grid;">
                            <strong style="font-weight: 600; line-height: 1rem;">Frame</strong>
                            <span style="color: var(--jds-muted); letter-spacing: -.025em;">@frame</span>
                        </span>
                    </span>
                    <span style="padding-inline-start: 1px; font-weight: 500;">Building the future of UI for web &amp; mobile.&nbsp;<br><span role="img" aria-label="로켓">🚀</span></span>
                    <span style="display: flex; gap: .5rem; color: var(--jds-muted);">
                        <span><strong style="color: var(--jds-overlay-foreground); font-weight: 600;">4</strong> Following</span>
                        <span><strong style="color: var(--jds-overlay-foreground); font-weight: 600;">97.1K</strong> Followers</span>
                    </span>
                </span>
            </x-jds::hover-card.content>
        </x-jds::hover-card>
    </p>
</div>

<script>
    (() => {
        const card = document.getElementById('controlled-hover-card');
        const toggle = document.getElementById('hover-card-toggle');
        const status = document.getElementById('hover-card-status');
        function setOpen(open) {
            card.isOpen = open;
            toggle.setAttribute('aria-expanded', String(card.isOpen));
            toggle.textContent = open ? 'Close HoverCard' : 'Open HoverCard';
            status.textContent = open ? 'open' : 'closed';
        }
        card.addEventListener('openchange', (event) => {
            if (event.target === card) setOpen(event.detail);
        });
        toggle.addEventListener('click', () => setOpen(!card.isOpen));
    })();
</script>
