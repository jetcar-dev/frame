@php($icon_cards_options = [
    ['starter', 'Starter', '프리랜서와 1인 제작자', 'US$12/월', 'M12 2v6m0 8v6M2 12h6m8 0h6M6 6l2 2m8 8 2 2m0-12-2 2m-8 8-2 2', '인기'],
    ['growth', 'Growth', '제품을 확장하는 소규모 팀', 'US$29/월', 'M3 18l6-6 4 4 7-8m-6 0h6v6', ''],
    ['business', 'Business', '고급 규정 준수가 필요한 기업', 'US$59/월', 'M3 21h18M6 21V9h12v12M9 9V5h6v4m-6 4h1m4 0h1m-6 4h1m4 0h1', ''],
    ['scale', 'Scale', '전용 인프라와 맞춤 연동이 필요한 팀', 'US$149/월', 'M3 8l9-5 9 5-9 5-9-5Zm0 4 9 5 9-5M3 16l9 5 9-5', ''],
    ['enterprise', 'Enterprise', '맞춤 계약과 온보딩이 필요한 기업', 'US$299/월', 'M12 22s7-3 7-10V5l-7-3-7 3v7c0 7 7 10 7 10Z', ''],
])

<style>
    .radio-cards-icon-cards .jds-radio-button-group__item { background: var(--jds-default); }
    .radio-cards-icon-cards-header { display: flex; align-items: center; gap: .75rem; padding-inline-end: 1.25rem; }
    .radio-cards-icon-cards-header .jds-radio-button-group__item-icon {
        display: grid; place-items: center; inline-size: 2rem; block-size: 2rem;
        border-radius: var(--jds-radius); background: var(--jds-surface); box-shadow: var(--jds-surface-shadow);
    }
    .radio-cards-icon-cards-header .jds-radio-button-group__item-icon svg { width: 1rem; height: 1rem; }
    .radio-cards-icon-cards-title { display: flex; align-items: center; flex-wrap: wrap; gap: .25rem .5rem; }
    .radio-cards-icon-cards-badge {
        border-radius: 999px; background: var(--jds-accent-soft); color: var(--jds-accent-soft-foreground);
        padding-inline: .375rem; font-size: .75rem; line-height: 1.25rem;
    }
    .radio-cards-icon-cards .jds-radio-button-group__item .jds-radio-button-group__item-content { padding-inline-end: 0; }
</style>

<x-jds::radio-button-group name="radio-cards-icon-cards" default-value="starter" class="radio-cards-icon-cards" style="width: 100%; max-width: 520px;">
    <x-jds::label>팀 구독</x-jds::label>
    @foreach($icon_cards_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-icon-cards-{{ $option }}-title" aria-describedby="radio-cards-icon-cards-{{ $option }}-description radio-cards-icon-cards-{{ $option }}-price">
            <x-jds::radio-button-group.item-content>
                <span class="radio-cards-icon-cards-header">
                    <x-jds::radio-button-group.item-icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}" /></svg></x-jds::radio-button-group.item-icon>
                    <span class="radio-cards-icon-cards-title">
                        <span id="radio-cards-icon-cards-{{ $option }}-title">{{ $title }}</span>
                        @if ($badge !== '')
                            <span class="radio-cards-icon-cards-badge" aria-hidden="true">{{ $badge }}</span>
                        @endif
                    </span>
                </span>
                <span id="radio-cards-icon-cards-{{ $option }}-price" style="margin-block-start: .5rem; font-size: 1.5rem; font-weight: 700; line-height: 2rem;">{{ $price }}</span>
                <span id="radio-cards-icon-cards-{{ $option }}-description" class="choice-demo-description" style="margin-block-start: .25rem; color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator>
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <circle cx="8" cy="8" r="7" />
                    <path d="m5.4 8 1.8 1.8 3.5-3.8" fill="none" stroke="var(--jds-default)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </x-jds::radio-button-group.indicator>
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
