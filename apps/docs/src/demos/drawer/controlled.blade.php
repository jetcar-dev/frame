<x-jds::drawer id="controlled-drawer" :is-open="false">
    <x-jds::button variant="secondary">제어된 Drawer 열기</x-jds::button>
    <x-jds::drawer.backdrop>
        <x-jds::drawer.content placement="right">
            <x-jds::drawer.dialog>
                <x-jds::drawer.header>
                    <x-jds::drawer.heading>제어된 Drawer</x-jds::drawer.heading>
                </x-jds::drawer.header>
                <x-jds::drawer.body>
                    <p>화면 가장자리에서 부드럽게 슬라이드하여 열리는 패널입니다.</p>
                </x-jds::drawer.body>
                <x-jds::drawer.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button slot="close">확인</x-jds::button>
                </x-jds::drawer.footer>
            </x-jds::drawer.dialog>
        </x-jds::drawer.content>
    </x-jds::drawer.backdrop>
</x-jds::drawer>

<script>
    const example = document.getElementById('controlled-drawer');
    example.addEventListener('openchange', event => { example.isOpen = event.detail; });
</script>
