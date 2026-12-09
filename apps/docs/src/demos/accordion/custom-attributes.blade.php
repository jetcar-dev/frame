@php
    $items = [
        ['주문은 어떻게 하나요?', '상품을 장바구니에 담은 뒤 배송지와 결제 정보를 입력하면 주문할 수 있습니다.', 'M3 5h10l1 9H2l1-9Zm3 0V4a2 2 0 0 1 4 0v1'],
        ['주문을 변경하거나 취소할 수 있나요?', '출고 전에는 주문 내역에서 변경하거나 취소할 수 있습니다. 주문 처리가 시작된 뒤에는 변경할 수 없습니다.', 'M4 2h8v12l-2-1-2 1-2-1-2 1V2Zm2 4h4m-4 3h4'],
        ['어떤 결제 수단을 사용할 수 있나요?', '신용카드와 체크카드, 간편결제를 사용할 수 있습니다.', 'M2 4h12v8H2zM2 7h12M4 10h3'],
        ['배송비는 얼마인가요?', '배송 지역과 주문 금액에 따라 달라지며 주문 화면에서 확인할 수 있습니다.', 'm2 5 6-3 6 3v6l-6 3-6-3V5Zm0 0 6 3 6-3M8 8v6'],
        ['해외로도 배송하나요?', '배송 가능한 국가와 요금은 배송 안내에서 확인할 수 있습니다.', 'M14 8a6 6 0 1 1-12 0 6 6 0 0 1 12 0ZM2 8h12M8 2c3 3 3 9 0 12M8 2C5 5 5 11 8 14'],
        ['환불은 어떻게 요청하나요?', '주문 내역에서 환불을 신청하거나 고객센터에 문의하세요.', 'M5 3 2 6l3 3M2 6h8a4 4 0 0 1 0 8H7'],
    ];
@endphp

<x-jds::accordion aria-label="주문 안내" data-custom="accordion" style="width: 100%; max-width: 28rem;">
    @foreach ($items as [$question, $answer, $icon])
        <x-jds::accordion.item data-custom="item">
            <x-jds::accordion.heading level="4" data-custom="heading">
                <x-jds::accordion.trigger :id="'example-heading-'.$loop->index" data-custom="trigger">
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"
                        style="margin-inline-end: .75rem; flex-shrink: 0; color: var(--jds-muted);">
                        <path d="{{ $icon }}" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ $question }}
                    <x-jds::accordion.indicator />
                </x-jds::accordion.trigger>
            </x-jds::accordion.heading>
            <x-jds::accordion.panel :id="'example-panel-'.$loop->index" data-custom="panel">
                <x-jds::accordion.body>{{ $answer }}</x-jds::accordion.body>
            </x-jds::accordion.panel>
        </x-jds::accordion.item>
    @endforeach
</x-jds::accordion>
