<style>
    .help-disclosures {
        box-sizing: border-box;
        max-width: 24rem;
        margin-inline: auto;
        padding: .5rem;
        border-radius: calc(var(--jds-radius) * 1.5);
        background: var(--jds-default-soft);
    }
    .help-disclosures .jds-button { justify-content: space-between; }
    .help-disclosures .jds-disclosure__indicator,
    .help-disclosures .jds-disclosure__body { color: var(--jds-muted); }
    .help-disclosures .jds-disclosure__body { font-size: .875rem; line-height: 1.25rem; }
    .help-disclosures .jds-separator { margin-block: .25rem; }
</style>

<x-jds::disclosure-group class="help-disclosures" role="group" aria-label="고객 지원">
    @foreach ([
        'billing' => ['청구', '청구서는 매월 1일에 발행됩니다.'],
        'support' => ['지원', 'help@example.com으로 문의해 주세요. 보통 영업일 기준 하루 안에 답변합니다.'],
    ] as $key => [$title, $body])
        @unless ($loop->first)
            <x-jds::separator />
        @endunless
        <x-jds::disclosure :id="$key">
            <x-jds::disclosure.heading>
                <x-jds::button slot="trigger" variant="ghost" full-width>
                    {{ $title }}
                    <x-jds::disclosure.indicator />
                </x-jds::button>
            </x-jds::disclosure.heading>
            <x-jds::disclosure.content>
                <x-jds::disclosure.body>{{ $body }}</x-jds::disclosure.body>
            </x-jds::disclosure.content>
        </x-jds::disclosure>
    @endforeach
</x-jds::disclosure-group>
