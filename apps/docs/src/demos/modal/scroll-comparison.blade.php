@php
    $modes = ['inside' => '내부', 'outside' => '외부'];
@endphp

<div id="modal-scroll-example" style="display: grid; gap: 1rem;">
    <x-jds::radio-group name="modal-scroll" default-value="inside" orientation="horizontal" aria-label="스크롤 위치">
        @foreach ($modes as $scroll => $label)
            <x-jds::radio :value="$scroll">
                <x-jds::radio.content>
                    <x-jds::radio.control><x-jds::radio.indicator /></x-jds::radio.control>
                    {{ $label }}
                </x-jds::radio.content>
            </x-jds::radio>
        @endforeach
    </x-jds::radio-group>

    @foreach ($modes as $scroll => $label)
        <div data-scroll-example="{{ $scroll }}" @if ($scroll !== 'inside') hidden @endif>
            <x-jds::modal>
                <x-jds::button variant="secondary">{{ $label }} 스크롤 Modal 열기</x-jds::button>
                <x-jds::modal.backdrop>
                    <x-jds::modal.container :scroll="$scroll">
                        <x-jds::modal.dialog class="scroll-comparison-dialog">
                            <x-jds::modal.header>
                                <x-jds::modal.heading>{{ $label }} 스크롤</x-jds::modal.heading>
                                <p style="margin: 0; font-size: .875rem; color: var(--jds-muted);">내부 스크롤에서는 본문만 이동하고, 외부 스크롤에서는 대화상자 전체가 이동합니다.</p>
                            </x-jds::modal.header>
                            <x-jds::modal.body>
                                @foreach (range(1, 30) as $item)
                                    <p style="margin: 0 0 .75rem;">{{ $item }}항. 이 예제는 약관처럼 긴 문서를 대화상자에 표시합니다. 마지막 문단까지 스크롤하며 제목과 버튼의 위치를 비교하세요.</p>
                                @endforeach
                            </x-jds::modal.body>
                            <x-jds::modal.footer>
                                <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                                <x-jds::button slot="close">확인</x-jds::button>
                            </x-jds::modal.footer>
                            <x-jds::modal.close-trigger />
                        </x-jds::modal.dialog>
                    </x-jds::modal.container>
                </x-jds::modal.backdrop>
            </x-jds::modal>
        </div>
    @endforeach
</div>

<style>
    @media (min-width: 40rem) {
        .scroll-comparison-dialog { max-width: 360px; }
    }
</style>

<script>
    (() => {
        const example = document.getElementById('modal-scroll-example');
        const choices = example.querySelectorAll('[data-scroll-example]');

        example.addEventListener('change', ({target}) => {
            if (!target.matches('input[name="modal-scroll"]') || !target.checked) return;

            for (const choice of choices) {
                choice.hidden = choice.dataset.scrollExample !== target.value;
            }
        });
    })();
</script>
