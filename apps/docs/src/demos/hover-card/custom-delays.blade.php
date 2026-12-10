@php($delays = [['Instant', 0, 0], ['Default (700 / 300)', 700, 300], ['Slow (1s / 500)', 1000, 500]])

<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1.5rem;">
    @foreach ($delays as [$label, $open, $close])
        <x-jds::hover-card :open-delay="$open" :close-delay="$close">
            <x-jds::hover-card.trigger>
                <x-jds::button variant="outline">{{ $label }}</x-jds::button>
            </x-jds::hover-card.trigger>
            <x-jds::hover-card.content aria-label="Neo Brutalism 미리보기" style="width: 18rem; padding: 0;">
                <x-jds::hover-card.arrow />
                <img src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/heroui-pro-landing/chat-message.webp"
                    alt="네오 브루탈리즘 스타일의 채팅 카드"
                    style="display: block; width: 100%; height: 9rem; object-fit: cover; border-radius: 1rem 1rem 0 0;">
                <span style="display: grid; gap: .25rem; padding: 1rem; font-size: .875rem; line-height: 1.25rem;">
                    <strong style="font-weight: 600;">Neo Brutalism</strong>
                    <span style="color: var(--jds-muted); line-height: 1.625;">Raw aesthetics, bold colors, and playful typography.</span>
                </span>
            </x-jds::hover-card.content>
        </x-jds::hover-card>
    @endforeach
</div>
