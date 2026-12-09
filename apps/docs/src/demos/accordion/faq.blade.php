@php
    $categories = [
        '주문' => [
            '주문은 어떻게 하나요?' => '상품을 장바구니에 담은 뒤 배송지와 결제 정보를 입력합니다.',
            '주문을 변경하거나 취소할 수 있나요?' => '상품이 출고되기 전에 주문 내역에서 변경하거나 취소할 수 있습니다.',
        ],
        '라이선스' => [
            '라이선스는 어떻게 구매하나요?' => '사용 목적에 맞는 라이선스를 선택한 뒤 결제합니다.',
            '표준 라이선스와 프로 라이선스는 어떻게 다른가요?' => '표준 라이선스는 개인이나 소규모 프로젝트용입니다. 프로 라이선스는 상업적 사용과 우선 지원을 포함합니다.',
        ],
        '지원' => [
            '어디에 문의하나요?' => '웹사이트의 문의 양식을 사용하거나 support@example.com으로 이메일을 보내세요.',
        ],
    ];
@endphp

<div style="display: grid; gap: 1.5rem; width: 100%;">
    <header>
        <h2 style="margin: 0; font-size: 1.5rem; font-weight: 700;">자주 묻는 질문</h2>
        <p style="margin: .25rem 0 1rem; color: var(--jds-muted); font-size: 1.125rem; font-weight: 500;">주문, 라이선스, 지원에 관한 안내입니다.</p>
    </header>
    @foreach ($categories as $category => $items)
        <section>
            <h3 style="margin: 0 0 .5rem; color: var(--jds-muted); font-weight: 500;">{{ $category }}</h3>
            <x-jds::accordion variant="surface" :aria-label="$category">
                @foreach ($items as $title => $body)
                    <x-jds::accordion.item>
                        <x-jds::accordion.heading level="4">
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
        </section>
    @endforeach
</div>
