<div {{ $rootAttributes() }}>
    <h2 class="jds-{{ $block() }}__announcement" data-jds-calendar-announcement aria-live="polite">{{ $gridLabel() }}</h2>
    {{ $slot }}
    <span hidden data-jds-calendar-values>
        @if ($submissionAttributes()->has('name'))
            @foreach ($values() as $boundary => $selectedDate)
                <input {{ $submissionAttributes($boundary)->merge(['value' => $selectedDate]) }}>
            @endforeach
        @endif
    </span>
</div>
