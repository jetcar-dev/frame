@aware(['jdsSelect' => null])
@props(['fullWidth' => false])
@if (isset($clear))
    <div class="jds-autocomplete__trigger-group">
        <button {{ $jdsSelect()->triggerAttributes($attributes, $fullWidth) }}>{{ $slot }}</button>
        {{ $clear }}
    </div>
@else
    <button {{ $jdsSelect()->triggerAttributes($attributes, $fullWidth) }}>{{ $slot }}</button>
@endif
