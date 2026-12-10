<x-jds::rating aria-label="선호도" :default-value="3" style="--jds-rating-active-color:var(--jds-danger)">
    <x-jds::rating.item :value="1" />
    <x-jds::rating.item :value="2"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21C8 18 2 13.5 2 8.5A5.5 5.5 0 0 1 12 5a5.5 5.5 0 0 1 10 3.5C22 13.5 16 18 12 21Z"/></svg></x-jds::rating.item>
    <x-jds::rating.item :value="3">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2 4 14h7l-1 8 10-12h-8z"/></svg>
    </x-jds::rating.item>
    <x-jds::rating.item :value="4"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21C8 18 2 13.5 2 8.5A5.5 5.5 0 0 1 12 5a5.5 5.5 0 0 1 10 3.5C22 13.5 16 18 12 21Z"/></svg></x-jds::rating.item>
    <x-jds::rating.item :value="5" />
</x-jds::rating>
