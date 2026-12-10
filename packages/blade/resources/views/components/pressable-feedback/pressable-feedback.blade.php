@props(['as' => 'button', 'isDisabled' => false])
@php
    if (! in_array($as, ['button', 'a', 'div', 'span'], true)) {
        throw new InvalidArgumentException('Invalid Frame Pressable Feedback element.');
    }
    $isDisabled = $isDisabled || in_array($attributes->get('aria-disabled'), [true, 'true'], true);
    $customButton = $as === 'div' || $as === 'span';
    $rootAttributes = $isDisabled ? $attributes->except($as === 'a' ? ['href', 'tabindex'] : ['tabindex']) : $attributes;
@endphp
<{{ $as }} {{ $rootAttributes->class('jds-pressable-feedback')->merge([
    'data-slot' => 'pressable-feedback',
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-custom-button' => $customButton ? 'true' : null,
    'type' => $as === 'button' ? 'button' : null,
    'disabled' => $as === 'button' && $isDisabled,
    'aria-disabled' => $isDisabled ? 'true' : null,
    'role' => $customButton ? 'button' : ($as === 'a' && $isDisabled ? 'link' : null),
    'tabindex' => $customButton && ! $isDisabled ? '0' : null,
]) }}>{{ $slot }}</{{ $as }}>
