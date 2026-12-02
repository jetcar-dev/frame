<template data-jds-calendar-year-template>
    @if ($slot->isEmpty())
        <x-jds::calendar.year-picker-cell />
    @else
        {{ $slot }}
    @endif
</template>
