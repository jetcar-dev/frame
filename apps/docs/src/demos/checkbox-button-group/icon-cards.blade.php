@php($icon_cards_options = [
    ['2fa', '2단계 인증', '모든 사용자 계정을 위한 인증', '', 'shield', '추천'],
    ['encryption', '암호화', '저장 및 전송 중인 데이터를 암호화합니다.', '', 'lock', ''],
    ['backup', '클라우드 백업', '안전한 클라우드 저장소에 매일 백업합니다.', '', 'cloud', ''],
    ['alert', '알림 시스템', '사고와 보안 위협을 실시간으로 알립니다.', '', 'bell', ''],
])
@php($icon_cards_icons = [
    'shield' => 'M12 22s7-3 7-10V5l-7-3-7 3v7c0 7 7 10 7 10Z',
    'lock' => 'M7 10V7a5 5 0 0 1 10 0v3M5 10h14v10H5z',
    'cloud' => 'M6 18a4 4 0 1 1 0-8h1a5 5 0 0 1 10-1 4.5 4.5 0 1 1 1.5 9H6Z',
    'bell' => 'M5 18h14l-2-3V9a5 5 0 0 0-10 0v6l-2 3Zm5 3h4',
])

<style>
    .checkbox-cards-icon-cards .jds-checkbox-button-group__item { background: var(--jds-default); }
    .checkbox-cards-icon-cards-header { display: flex; align-items: center; gap: .75rem; padding-inline-end: 1.25rem; }
    .checkbox-cards-icon-cards-header .jds-checkbox-button-group__item-icon {
        display: grid; place-items: center; inline-size: 2rem; block-size: 2rem;
        border-radius: var(--jds-radius); background: var(--jds-surface); box-shadow: var(--jds-surface-shadow);
    }
    .checkbox-cards-icon-cards-header .jds-checkbox-button-group__item-icon svg { width: 1rem; height: 1rem; }
    .checkbox-cards-icon-cards-title { display: flex; align-items: center; flex-wrap: wrap; gap: .25rem .5rem; }
    .checkbox-cards-icon-cards-badge {
        border-radius: 999px; background: var(--jds-accent-soft); color: var(--jds-accent-soft-foreground);
        padding-inline: .375rem; font-size: .75rem; line-height: 1.25rem;
    }
    .checkbox-cards-icon-cards .jds-checkbox-button-group__item .jds-checkbox-button-group__item-content { padding-inline-end: 0; }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-icon-cards[]" :default-value="['2fa', 'encryption']" class="checkbox-cards-icon-cards" style="width: 100%; max-width: 520px;">
    <x-jds::label>보안 도구</x-jds::label>
    @foreach($icon_cards_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-icon-cards-{{ $option }}-title" aria-describedby="checkbox-cards-icon-cards-{{ $option }}-description">
            <x-jds::checkbox-button-group.item-content>
                <span class="checkbox-cards-icon-cards-header">
                    <x-jds::checkbox-button-group.item-icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon_cards_icons[$icon] }}" /></svg></x-jds::checkbox-button-group.item-icon>
                    <span class="checkbox-cards-icon-cards-title">
                        <span id="checkbox-cards-icon-cards-{{ $option }}-title">{{ $title }}</span>
                        @if ($badge !== '')
                            <span class="checkbox-cards-icon-cards-badge" aria-hidden="true">{{ $badge }}</span>
                        @endif
                    </span>
                </span>
                <span id="checkbox-cards-icon-cards-{{ $option }}-description" class="choice-demo-description" style="margin-block-start: .5rem; color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator>
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <circle cx="8" cy="8" r="7" />
                    <path d="m5.4 8 1.8 1.8 3.5-3.8" fill="none" stroke="var(--jds-default)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </x-jds::checkbox-button-group.indicator>
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
