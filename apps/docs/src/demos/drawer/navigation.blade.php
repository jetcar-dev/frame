<x-jds::drawer>
    <x-jds::button variant="secondary">메뉴 열기</x-jds::button>
    <x-jds::drawer.backdrop>
        <x-jds::drawer.content placement="left">
            <x-jds::drawer.dialog>
                <x-jds::drawer.close-trigger />
                <x-jds::drawer.header>
                    <x-jds::drawer.heading>탐색</x-jds::drawer.heading>
                </x-jds::drawer.header>
                <x-jds::drawer.body>
                    <nav aria-label="계정 메뉴" style="display:grid;gap:.5rem">
                        <x-jds::button variant="ghost" slot="close">대시보드</x-jds::button>
                        <x-jds::button variant="ghost" slot="close">프로필</x-jds::button>
                        <x-jds::button variant="ghost" slot="close">설정</x-jds::button>
                        <x-jds::button variant="ghost" slot="close">도움말</x-jds::button>
                    </nav>
                </x-jds::drawer.body>

            </x-jds::drawer.dialog>
        </x-jds::drawer.content>
    </x-jds::drawer.backdrop>
</x-jds::drawer>
