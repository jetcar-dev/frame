<div style="display: grid; gap: 1.5rem; width: 100%;">
@foreach (['sm', 'md', 'lg'] as $size)
    <div style="display: grid; gap: .5rem;">
        <span style="font-size: .75rem; color: var(--jds-muted);">{{ strtoupper($size) }}</span>
        <x-jds::pagination :total-pages="3" style="justify-content: center;" :size="$size" :aria-label="$size">
            <x-jds::pagination.content>
                <x-jds::pagination.item>
                    <x-jds::pagination.previous>
                        <x-jds::pagination.previous-icon /><span>이전</span>
                    </x-jds::pagination.previous>
                </x-jds::pagination.item>
                @for ($number = 1; $number <= 3; $number++)
                    <x-jds::pagination.item>
                        <x-jds::pagination.link :page="$number">{{ $number }}</x-jds::pagination.link>
                    </x-jds::pagination.item>
                    @endfor
                <x-jds::pagination.item>
                    <x-jds::pagination.next>
                        <span>다음</span><x-jds::pagination.next-icon />
                    </x-jds::pagination.next>
                </x-jds::pagination.item>
            </x-jds::pagination.content>
        </x-jds::pagination>
    </div>
@endforeach
</div>
