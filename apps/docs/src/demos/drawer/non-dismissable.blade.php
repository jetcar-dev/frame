<x-jds::drawer>
    <x-jds::button variant="secondary">중요한 작업</x-jds::button>
    <x-jds::drawer.backdrop :is-dismissable="false">
        <x-jds::drawer.content>
            <x-jds::drawer.dialog>
                <x-jds::drawer.header>
                    <x-jds::drawer.heading>변경사항 확인</x-jds::drawer.heading>
                </x-jds::drawer.header>
                <x-jds::drawer.body>
                    <p>배경을 클릭하거나 패널을 드래그해도 닫히지 않습니다. 아래 버튼이나 Escape 키로 닫을 수 있습니다.</p>
                </x-jds::drawer.body>
                <x-jds::drawer.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button slot="close">확인</x-jds::button>
                </x-jds::drawer.footer>
            </x-jds::drawer.dialog>
        </x-jds::drawer.content>
    </x-jds::drawer.backdrop>
</x-jds::drawer>
