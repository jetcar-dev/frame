<div style="width: 100%; overflow-x: auto; padding-block: .25rem;">
<x-jds::pagination :total-pages="12" id="demo-controlled" controlled windowed>
    <x-jds::pagination.summary><span data-range>총 120개 중 1–10개 표시</span></x-jds::pagination.summary>
    <x-jds::pagination.content>
        <x-jds::pagination.item>
            <x-jds::pagination.previous>
                <x-jds::pagination.previous-icon /><span>이전</span>
            </x-jds::pagination.previous>
        </x-jds::pagination.item>
        @for ($number = 1; $number <= 12; $number++)
            @if ($number === 12)
                <x-jds::pagination.item ellipsis="end"><x-jds::pagination.ellipsis /></x-jds::pagination.item>
            @endif
            <x-jds::pagination.item :page="$number">
                <x-jds::pagination.link :page="$number">{{ $number }}</x-jds::pagination.link>
            </x-jds::pagination.item>
            @if ($number === 1)
                <x-jds::pagination.item ellipsis="start"><x-jds::pagination.ellipsis /></x-jds::pagination.item>
            @endif
        @endfor
        <x-jds::pagination.item>
            <x-jds::pagination.next>
                <span>다음</span><x-jds::pagination.next-icon />
            </x-jds::pagination.next>
        </x-jds::pagination.item>
    </x-jds::pagination.content>
</x-jds::pagination>
</div>

<script>
    (() => {
        const root = document.getElementById('demo-controlled');
        const output = root.querySelector('[data-range]');
        root.addEventListener('jds:pagination-change', ({detail: {page}}) => {
            root.dispatchEvent(new CustomEvent('jds:pagination-set-page', {bubbles: true, detail: {page}}));
            output.textContent = '총 120개 중 ' + ((page - 1) * 10 + 1) + '–' + page * 10 + '개 표시';
        });
    })();
</script>
