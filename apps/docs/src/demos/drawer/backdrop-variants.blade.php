<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
    @foreach (['opaque' => '불투명', 'blur' => '흐림', 'transparent' => '투명'] as $variant => $label)
        <x-jds::drawer>
            <x-jds::button variant="secondary">{{ $label }}</x-jds::button>
            <x-jds::drawer.backdrop :variant="$variant">
                <x-jds::drawer.content>
                    <x-jds::drawer.dialog>
                        <x-jds::drawer.handle />
                        <x-jds::drawer.close-trigger />
                        <x-jds::drawer.header>
                            <x-jds::drawer.heading>{{ $label }} 배경</x-jds::drawer.heading>
                        </x-jds::drawer.header>
                        <x-jds::drawer.body>
                            <p>이 패널은 <code>{{ $variant }}</code> 배경 변형을 사용합니다.</p>
                        </x-jds::drawer.body>
                        <x-jds::drawer.footer>
                            <x-jds::button slot="close" full-width>닫기</x-jds::button>
                        </x-jds::drawer.footer>
                    </x-jds::drawer.dialog>
                </x-jds::drawer.content>
            </x-jds::drawer.backdrop>
        </x-jds::drawer>
    @endforeach
</div>
