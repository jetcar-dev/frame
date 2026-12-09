@php
    $items = [
        ['주문은 어떻게 하나요?', '상품을 장바구니에 담은 뒤 배송지와 결제 정보를 입력하면 주문할 수 있습니다.', 'M3 5h10l1 9H2l1-9Zm3 0V4a2 2 0 0 1 4 0v1'],
        ['주문을 변경하거나 취소할 수 있나요?', '출고 전에는 주문 내역에서 변경하거나 취소할 수 있습니다. 주문 처리가 시작된 뒤에는 변경할 수 없습니다.', 'M4 2h8v12l-2-1-2 1-2-1-2 1V2Zm2 4h4m-4 3h4'],
        ['어떤 결제 수단을 사용할 수 있나요?', '신용카드와 체크카드, 간편결제를 사용할 수 있습니다.', 'M2 4h12v8H2zM2 7h12M4 10h3'],
    ];
@endphp

<x-jds::accordion hide-separator style="width: 100%; max-width: 28rem;">
    @foreach ($items as [$question, $answer, $icon])
        <x-jds::accordion.item>
            <x-jds::accordion.heading>
                <x-jds::accordion.trigger>
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"
                        style="margin-inline-end: .75rem; flex-shrink: 0; color: var(--jds-muted);">
                        <path d="{{ $icon }}" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ $question }}
                    <x-jds::accordion.indicator />
                </x-jds::accordion.trigger>
            </x-jds::accordion.heading>
            <x-jds::accordion.panel>
                <x-jds::accordion.body>{{ $answer }}</x-jds::accordion.body>
            </x-jds::accordion.panel>
        </x-jds::accordion.item>
    @endforeach
</x-jds::accordion>
