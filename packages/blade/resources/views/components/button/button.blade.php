@aware(['jdsButtonGroup' => null])

<button {{ $buttonAttributes($attributes, $jdsButtonGroup?->__invoke()) }}>@if ($loadingText !== null)
    <span class="jds-button__content">{{ $slot }}</span>
    <span class="jds-button__loading-text">{{ $loadingText }}</span>
@else
    {{ $slot }}
@endif</button>
