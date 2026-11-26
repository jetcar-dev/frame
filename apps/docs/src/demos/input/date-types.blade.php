<div class="date-input-types">
    <div class="jds-textfield">
        <x-jds::label for="date-type">날짜</x-jds::label>
        <x-jds::input id="date-type" type="date" value="2026-11-19" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="month-type">월</x-jds::label>
        <x-jds::input id="month-type" type="month" value="2026-11" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="week-type">주</x-jds::label>
        <x-jds::input id="week-type" type="week" value="2026-W47" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="time-type">시간</x-jds::label>
        <x-jds::input id="time-type" type="time" value="09:30" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="datetime-type">날짜와 시간</x-jds::label>
        <x-jds::input id="datetime-type" type="datetime-local" value="2026-11-19T09:30" full-width />
    </div>
</div>

<style>
    .date-input-types {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr));
        gap: .75rem;
        width: min(100%, 27rem);
    }

    .date-input-types > div { min-width: 0; }
</style>
