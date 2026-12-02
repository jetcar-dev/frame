<x-jds::modal>
    <x-jds::button variant="secondary">Select가 있는 Modal 열기</x-jds::button>
    <x-jds::modal.backdrop>
        <x-jds::modal.container>
            <x-jds::modal.dialog style="max-width:360px">
                <x-jds::modal.close-trigger />
                <x-jds::modal.header>
                    <x-jds::modal.heading>담당 부서 선택</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>
                    <x-jds::select name="department" class="w-full">
                        <x-jds::label>부서</x-jds::label>
                        <x-jds::select.trigger>
                            <x-jds::select.value />
                            <x-jds::select.indicator />
                        </x-jds::select.trigger>
                        <x-jds::select.popover>
                            <x-jds::list-box>
                                <x-jds::list-box.item id="design">디자인</x-jds::list-box.item>
                                <x-jds::list-box.item id="development">개발</x-jds::list-box.item>
                                <x-jds::list-box.item id="support">지원</x-jds::list-box.item>
                            </x-jds::list-box>
                        </x-jds::select.popover>
                    </x-jds::select>
                </x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button slot="close">확인</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
