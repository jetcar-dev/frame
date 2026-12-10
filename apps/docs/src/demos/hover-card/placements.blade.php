@php($placements = ['top' => 'Top', 'left' => 'Left', 'right' => 'Right', 'bottom' => 'Bottom'])

<div style="display: grid; justify-items: center; gap: .75rem;">
    <span style="color: var(--jds-muted); font-size: .875rem;">Hover buttons</span>
    <div style="display: grid; width: 5.8125rem; gap: 1rem;">
        @foreach ($placements as $placement => $label)
            <x-jds::hover-card>
                <x-jds::hover-card.trigger style="width: 100%;">
                    <x-jds::button variant="outline" style="width: 100%;">{{ $label }}</x-jds::button>
                </x-jds::hover-card.trigger>
                <x-jds::hover-card.content :placement="$placement" :aria-label="$label.' 방향 프로필 미리보기'">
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
        @endforeach
    </div>
</div>
