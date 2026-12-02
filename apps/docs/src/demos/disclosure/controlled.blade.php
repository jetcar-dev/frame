<x-jds::disclosure id="delivery" :is-expanded="false" style="width: 100%; max-width: 28rem; text-align: center;">
    <x-jds::disclosure.heading>
        <x-jds::button slot="trigger" variant="secondary">
            배송 안내
            <x-jds::disclosure.indicator />
        </x-jds::button>
    </x-jds::disclosure.heading>
    <x-jds::disclosure.content>
        <x-jds::disclosure.body>주문 내역에서 배송 상태와 도착 예정일을 확인할 수 있습니다.</x-jds::disclosure.body>
    </x-jds::disclosure.content>
</x-jds::disclosure>

<script>
    (() => {
        const delivery = document.getElementById('delivery');

        delivery.addEventListener('jds:disclosure-change', (event) => {
            if (event.target !== delivery) return;
            delivery.dispatchEvent(new CustomEvent('jds:disclosure-set-expanded', {
                bubbles: true,
                detail: {expanded: event.detail.expanded},
            }));
        });
    })();
</script>
