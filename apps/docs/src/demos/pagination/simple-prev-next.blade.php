<x-jds::pagination :total-pages="10" id="demo-simple-prev-next">
    <x-jds::pagination.summary><span data-range>총 50개 중 1–5개 표시</span></x-jds::pagination.summary>
    <x-jds::pagination.content>
        <x-jds::pagination.item>
            <x-jds::pagination.previous>
                <x-jds::pagination.previous-icon /><span>이전</span>
            </x-jds::pagination.previous>
        </x-jds::pagination.item>
        <x-jds::pagination.item>
            <x-jds::pagination.next>
                <span>다음</span><x-jds::pagination.next-icon />
            </x-jds::pagination.next>
        </x-jds::pagination.item>
    </x-jds::pagination.content>
</x-jds::pagination>

<script>
    (() => {
        const root = document.getElementById('demo-simple-prev-next');
        const output = root.querySelector('[data-range]');
        root.addEventListener('jds:pagination-change', ({detail: {page}}) => {
            output.textContent = '총 50개 중 ' + ((page - 1) * 5 + 1) + '–' + page * 5 + '개 표시';
        });
    })();
</script>
