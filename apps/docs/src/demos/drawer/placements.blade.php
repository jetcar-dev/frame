<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
    @foreach (['bottom' => '아래', 'top' => '위', 'left' => '왼쪽', 'right' => '오른쪽'] as $placement => $label)
        <x-jds::drawer>
            <x-jds::button variant="secondary">{{ $label }}</x-jds::button>
            <x-jds::drawer.backdrop>
                <x-jds::drawer.content :placement="$placement">
                    <x-jds::drawer.dialog>
                        <x-jds::drawer.close-trigger />
                        @if ($placement === 'bottom')
                            <x-jds::drawer.handle />
                        @endif
                        <x-jds::drawer.header>
                            <x-jds::drawer.heading>{{ $label }} 패널</x-jds::drawer.heading>
                        </x-jds::drawer.header>
                        <x-jds::drawer.body>
                            <p>화면 <strong>{{ $label }}</strong> 가장자리에서 패널이 열립니다.</p>
                        </x-jds::drawer.body>
                        <x-jds::drawer.footer>
                            <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                            <x-jds::button slot="close">완료</x-jds::button>
                        </x-jds::drawer.footer>
                        @if ($placement === 'top')
                            <x-jds::drawer.handle />
                        @endif
                    </x-jds::drawer.dialog>
                </x-jds::drawer.content>
            </x-jds::drawer.backdrop>
        </x-jds::drawer>
    @endforeach
</div>
