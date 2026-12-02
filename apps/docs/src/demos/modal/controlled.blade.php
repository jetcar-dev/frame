<x-jds::modal id="controlled-modal" :is-open="false">
    <x-jds::button variant="secondary">제어된 Modal 열기</x-jds::button>
    <x-jds::modal.backdrop>
        <x-jds::modal.container>
            <x-jds::modal.dialog style="max-width:360px">
                <x-jds::modal.close-trigger />
                <x-jds::modal.header>
                    <x-jds::modal.heading>제어된 Modal</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>
                    <p>접근성을 갖춘 화면을 빠르게 구성할 수 있는 Laravel Blade UI 라이브러리입니다.</p>
                </x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button slot="close" style="width:100%">계속</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>

<script>
    const example = document.getElementById('controlled-modal');
    example.addEventListener('openchange', event => { example.isOpen = event.detail; });
</script>
