<x-jds::drawer>
    <x-jds::button variant="secondary">프로필 편집</x-jds::button>
    <x-jds::drawer.backdrop>
        <x-jds::drawer.content placement="right">
            <x-jds::drawer.dialog>
                <x-jds::drawer.close-trigger />
                <x-jds::drawer.header>
                    <x-jds::drawer.heading>프로필 편집</x-jds::drawer.heading>
                </x-jds::drawer.header>
                <x-jds::drawer.body>
                    <form id="drawer-example-form" style="display:grid;gap:1rem">
                        <x-jds::text-field name="name" type="text" variant="secondary" is-required>
                            <x-jds::label>이름</x-jds::label>
                            <x-jds::input placeholder="이름을 입력하세요" />
                        </x-jds::text-field>
                        <x-jds::text-field name="email" type="email" variant="secondary" is-required>
                            <x-jds::label>이메일</x-jds::label>
                            <x-jds::input placeholder="name@example.com" />
                        </x-jds::text-field>
                        <x-jds::text-field name="bio" type="text" variant="secondary" is-required>
                            <x-jds::label>소개</x-jds::label>
                            <x-jds::input placeholder="간단한 소개를 입력하세요" />
                        </x-jds::text-field>
                    </form>
                </x-jds::drawer.body>
                <x-jds::drawer.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button type="submit" form="drawer-example-form">변경사항 저장</x-jds::button>
                </x-jds::drawer.footer>
            </x-jds::drawer.dialog>
        </x-jds::drawer.content>
    </x-jds::drawer.backdrop>
</x-jds::drawer>
<script>
    document.getElementById('drawer-example-form').addEventListener('submit', (event) => {
        event.preventDefault();
        event.target.closest('[data-jds-overlay]').isOpen = false;
    });
</script>
