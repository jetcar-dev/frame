<style>
    .demo-accordion .jds-accordion__trigger { color: var(--jds-accent); }
    .demo-accordion .jds-accordion__body-inner { padding-inline: 1.5rem; }
</style>

<x-jds::accordion variant="surface" class="demo-accordion" style="max-width: 28rem;">
    @foreach (['기본 설정' => '계정과 프로필을 설정합니다.', '배송 안내' => '배송 일정과 수령 방법을 확인합니다.', '결제 안내' => '사용할 수 있는 결제 수단을 확인합니다.'] as $title => $body)
        <x-jds::accordion.item>
            <x-jds::accordion.heading>
                <x-jds::accordion.trigger>
                    {{ $title }}
                    <x-jds::accordion.indicator />
                </x-jds::accordion.trigger>
            </x-jds::accordion.heading>
            <x-jds::accordion.panel>
                <x-jds::accordion.body>{{ $body }}</x-jds::accordion.body>
            </x-jds::accordion.panel>
        </x-jds::accordion.item>
    @endforeach
</x-jds::accordion>
