<x-jds::pagination :total-pages="3" style="justify-content: center;">
    <x-jds::pagination.content>
        <x-jds::pagination.item>
            <x-jds::pagination.previous is-disabled>
                <x-jds::pagination.previous-icon /><span>이전</span>
            </x-jds::pagination.previous>
        </x-jds::pagination.item>
        @for ($number = 1; $number <= 3; $number++)
            <x-jds::pagination.item>
                <x-jds::pagination.link :page="$number">{{ $number }}</x-jds::pagination.link>
            </x-jds::pagination.item>
            @endfor
        <x-jds::pagination.item>
            <x-jds::pagination.next is-disabled>
                <span>다음</span><x-jds::pagination.next-icon />
            </x-jds::pagination.next>
        </x-jds::pagination.item>
    </x-jds::pagination.content>
</x-jds::pagination>
