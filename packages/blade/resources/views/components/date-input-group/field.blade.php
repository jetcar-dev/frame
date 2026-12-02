<div {{ $fieldAttributes() }}>
    {{ $fieldContent($slot) }}
    <input type="text" hidden tabindex="-1" {{ $valueAttribute }} {{ $submissionAttributes() }}>
</div>
