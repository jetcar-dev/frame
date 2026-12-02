<style>
    .demo-pagination .jds-pagination__content { padding: .25rem; border-radius: calc(var(--radius) * 1.5); background: var(--default); }
    .demo-pagination .jds-pagination__link:not([data-active]) { --pagination-link-fg: var(--muted); --pagination-link-bg-hover: var(--surface); }
    .demo-pagination .jds-pagination__link[data-active] { --pagination-link-bg: var(--accent); --pagination-link-bg-hover: var(--accent-hover); --pagination-link-bg-pressed: var(--accent-hover); --pagination-link-fg: var(--accent-foreground); }
</style>

<x-jds::pagination :total-pages="3" style="justify-content: center;" :page="2" class="demo-pagination">
    <x-jds::pagination.content>
        <x-jds::pagination.item>
            <x-jds::pagination.previous aria-label="이전">
                <x-jds::pagination.previous-icon />
            </x-jds::pagination.previous>
        </x-jds::pagination.item>
        @for ($number = 1; $number <= 3; $number++)
            <x-jds::pagination.item>
                <x-jds::pagination.link :page="$number">{{ $number }}</x-jds::pagination.link>
            </x-jds::pagination.item>
            @endfor
        <x-jds::pagination.item>
            <x-jds::pagination.next aria-label="다음">
                <x-jds::pagination.next-icon />
            </x-jds::pagination.next>
        </x-jds::pagination.item>
    </x-jds::pagination.content>
</x-jds::pagination>
