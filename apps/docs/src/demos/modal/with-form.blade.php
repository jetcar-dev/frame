<x-jds::modal>
    <x-jds::button variant="secondary">문의하기</x-jds::button>
    <x-jds::modal.backdrop>
        <x-jds::modal.container>
            <x-jds::modal.dialog>
                <x-jds::modal.close-trigger />
                <x-jds::modal.header>
                    <x-jds::modal.heading>문의하기</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>
                    <form id="modal-example-form" style="display:grid;gap:1rem">
                        <x-jds::text-field name="name" type="text" variant="secondary" is-required>
                            <x-jds::label>이름</x-jds::label>
                            <x-jds::input placeholder="이름을 입력하세요" />
                        </x-jds::text-field>
                        <x-jds::text-field name="email" type="email" variant="secondary" is-required>
                            <x-jds::label>이메일</x-jds::label>
                            <x-jds::input placeholder="name@example.com" />
                        </x-jds::text-field>
                        <x-jds::text-field name="phone" type="tel" variant="secondary" is-required>
                            <x-jds::label>전화번호</x-jds::label>
                            <x-jds::input placeholder="010-0000-0000" />
                        </x-jds::text-field>
                        <x-jds::text-field name="company" type="text" variant="secondary" is-required>
                            <x-jds::label>회사</x-jds::label>
                            <x-jds::input placeholder="회사명을 입력하세요" />
                        </x-jds::text-field>
                        <x-jds::text-field name="message" type="text" variant="secondary" is-required>
                            <x-jds::label>메시지</x-jds::label>
                            <x-jds::input placeholder="문의 내용을 입력하세요" />
                        </x-jds::text-field>
                    </form>
                </x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button type="submit" form="modal-example-form">메시지 보내기</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
<script>
    document.getElementById('modal-example-form').addEventListener('submit', (event) => {
        event.preventDefault();
        event.target.closest('[data-jds-overlay]').isOpen = false;
    });
</script>
