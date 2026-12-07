<div {{ $containerAttributes() }}>
    {{ $slot }}
    <input {{ $inputAttributes() }}>
</div>
@if ($validationErrors !== [])
    <x-jds::field-error :id="$errorId()">{{ implode(' ', $validationErrors) }}</x-jds::field-error>
@endif
