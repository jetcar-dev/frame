@props(['textValue' => null, 'value' => null, 'href' => null, 'disabled' => false])

@php
    $disabled = $disabled === '' || filter_var($disabled, FILTER_VALIDATE_BOOLEAN);
    $control = filled($href) ? 'a' : ($value !== null ? 'button' : 'span');
    $control = $disabled ? 'span' : $control;
@endphp

<div {{ $attributes->class('jds-chat-list-view__item')->merge([
    'data-slot' => 'chat-list-view-item',
    'role' => 'row',
    'tabindex' => $control === 'span' && ! $disabled ? '-1' : null,
    'data-value' => $value,
    'data-text-value' => $textValue,
    'aria-label' => $textValue,
    'aria-disabled' => $disabled ? 'true' : null,
    'data-disabled' => $disabled ? 'true' : null,
]) }}>
    <div class="jds-chat-list-view__cell" role="gridcell" aria-colindex="1">
        <{{ $control }} class="jds-chat-list-view__control"
            @if ($control === 'a') href="{{ $href }}" tabindex="-1"
            @elseif ($control === 'button') type="button" tabindex="-1"
            @endif
        >{{ $slot }}</{{ $control }}>
    </div>
</div>
