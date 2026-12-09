@aware(['jdsSegment' => null])
@props(['itemKey' => null, 'isDisabled' => false])
@php
    $group = $jdsSegment?->__invoke();
    if (! $group) {
        throw new LogicException('Frame Segment Item must be inside a Segment.');
    }
    $key = (string) ($itemKey ?? $attributes->get('id', ''));
    $selected = $group->register($key);
    $disabled = $isDisabled || $group->isDisabled;
@endphp
<button {{ $attributes->class('jds-segment__item')->merge([
    'data-slot' => 'segment-item',
    'data-key' => $key,
    'data-selected' => $selected ? 'true' : null,
    'data-disabled' => $disabled ? 'true' : null,
    'type' => 'button',
    'role' => 'radio',
    'aria-checked' => $selected ? 'true' : 'false',
    'tabindex' => $selected && ! $disabled ? '0' : '-1',
    'disabled' => $disabled,
]) }}>
    {{ $slot }}
    @isset($expandedLabel)
        <span data-slot="segment-expanded-label" class="jds-segment__expanded-label"><span>{{ $expandedLabel }}</span></span>
    @endisset
</button>
