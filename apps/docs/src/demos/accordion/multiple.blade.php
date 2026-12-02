<x-jds::accordion allows-multiple-expanded style="width: 100%; max-width: 28rem;">
    @foreach ([
        '시작하기' => 'Frame을 설치하고 첫 컴포넌트를 사용합니다.',
        '핵심 개념' => '하위 요소와 슬롯을 조합하고 접근성 속성을 지정합니다.',
        '고급 사용법' => 'CSS 변수와 공개 클래스로 테마와 스타일을 구성합니다.',
        '권장 사항' => '컴포넌트의 키보드 조작과 상태를 검수합니다.',
    ] as $title => $body)
        <x-jds::accordion.item>
            <x-jds::accordion.heading>
                <x-jds::accordion.trigger>
                    {{ $title }}
                    <x-jds::accordion.indicator />
                </x-jds::accordion.trigger>
            </x-jds::accordion.heading>
            <x-jds::accordion.panel>
                <x-jds::accordion.body>{{ $body }}</x-jds::accordion.body>
            </x-jds::accordion.panel>
        </x-jds::accordion.item>
    @endforeach
</x-jds::accordion>
