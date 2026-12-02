<x-jds::pagination :total-pages="3" style="justify-content: center;">
    <x-jds::pagination.content>
        <x-jds::pagination.item>
            <x-jds::pagination.previous>
                <x-jds::pagination.previous-icon><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 8H2m0 0 5-5M2 8l5 5"/></svg></x-jds::pagination.previous-icon><span>뒤로</span>
            </x-jds::pagination.previous>
        </x-jds::pagination.item>
        @for ($number = 1; $number <= 3; $number++)
            <x-jds::pagination.item>
                <x-jds::pagination.link :page="$number">{{ $number }}</x-jds::pagination.link>
            </x-jds::pagination.item>
            @endfor
        <x-jds::pagination.item>
            <x-jds::pagination.next>
                <span>앞으로</span><x-jds::pagination.next-icon><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 8h12m0 0L9 3m5 5-5 5"/></svg></x-jds::pagination.next-icon>
            </x-jds::pagination.next>
        </x-jds::pagination.item>
    </x-jds::pagination.content>
</x-jds::pagination>
