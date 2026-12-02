<x-jds::drawer>
    <x-jds::button variant="secondary">이용 약관</x-jds::button>
    <x-jds::drawer.backdrop>
        <x-jds::drawer.content>
            <x-jds::drawer.dialog>
                <x-jds::drawer.handle />
                <x-jds::drawer.close-trigger />
                <x-jds::drawer.header>
                    <x-jds::drawer.heading>이용 약관</x-jds::drawer.heading>
                </x-jds::drawer.header>
                <x-jds::drawer.body>
                    @foreach (range(1, 20) as $item)
                        <p style="margin: 0 0 .75rem;">{{ $item }}항. 이용 조건과 변경 사항은 서비스 안내에서 확인할 수 있습니다. 내용을 끝까지 읽은 뒤 동의 여부를 선택하세요.</p>
                    @endforeach
                </x-jds::drawer.body>
                <x-jds::drawer.footer>
                    <x-jds::button variant="secondary" slot="close">거절</x-jds::button>
                    <x-jds::button slot="close">동의</x-jds::button>
                </x-jds::drawer.footer>
            </x-jds::drawer.dialog>
        </x-jds::drawer.content>
    </x-jds::drawer.backdrop>
</x-jds::drawer>
