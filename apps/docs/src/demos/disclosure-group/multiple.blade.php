<div style="max-width: 28rem;">
    <x-jds::disclosure-group allows-multiple-expanded :default-expanded-keys="['shipping']" role="group" aria-label="배송 및 반품 안내">
        @foreach ([
            'shipping' => ['배송 안내', '주문 내역에서 배송 상태와 도착 예정일을 확인할 수 있습니다.'],
            'returns' => ['반품 안내', '상품 수령 후 주문 내역에서 반품을 신청할 수 있습니다.'],
        ] as $key => [$title, $description])
            <x-jds::disclosure :id="$key">
                <x-jds::disclosure.heading>
                    <x-jds::disclosure.trigger>
                        {{ $title }}
                        <x-jds::disclosure.indicator />
                    </x-jds::disclosure.trigger>
                </x-jds::disclosure.heading>
                <x-jds::disclosure.content>
                    <x-jds::disclosure.body>{{ $description }}</x-jds::disclosure.body>
                </x-jds::disclosure.content>
            </x-jds::disclosure>
        @endforeach
    </x-jds::disclosure-group>
</div>
