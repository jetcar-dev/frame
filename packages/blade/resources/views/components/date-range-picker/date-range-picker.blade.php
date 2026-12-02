<div {{ $fieldAttributes() }}>
    {{ $fieldContent($slot) }}
    @foreach (['start', 'end'] as $boundary)
        <input type="text" hidden tabindex="-1" data-jds-date-range-picker-value="{{ $boundary }}" {{ $rangeSubmissionAttributes($boundary) }}>
    @endforeach
</div>
