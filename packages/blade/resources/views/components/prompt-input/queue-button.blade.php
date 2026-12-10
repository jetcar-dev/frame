@aware(['jdsPromptInput' => null, 'reorderable' => false])
@props(['size' => 'sm', 'variant' => 'ghost', 'isDisabled' => false, 'isIconOnly' => null])
@php
    $ownDisabled = $isDisabled || $attributes->has('disabled');
    $prompt = $jdsPromptInput?->__invoke();
    $label = match ($kind) {
        'handle' => '대기 메시지 순서 변경',
        'remove' => '대기 메시지 삭제',
        'more' => '대기 메시지 추가 작업',
        'steer' => '다음 응답으로 보내기',
        default => null,
    };
    $parts = $attributes->except('disabled')->class('jds-prompt-input__queue-item-'.$kind)->merge([
        'data-slot' => 'prompt-input-queue-item-'.$kind,
        'aria-label' => $label,
        'data-part-disabled' => $ownDisabled ? 'true' : null,
    ]);
@endphp
<x-jds::button
    :$size :$variant :is-icon-only="$isIconOnly ?? in_array($kind, ['remove', 'more'], true)"
    :is-disabled="$ownDisabled || $prompt?->isDisabled || ($kind === 'handle' && ! $reorderable)"
    :attributes="$parts"
>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @elseif ($kind === 'steer')
        @include('jds::components.prompt-input.icon', ['icon' => 'steer', 'iconClass' => 'jds-prompt-input__queue-steer-arrow'])
        Steer
    @elseif ($kind !== 'action')
        @include('jds::components.prompt-input.icon', ['icon' => $kind, 'iconClass' => 'jds-prompt-input__queue-icon'])
    @endif
</x-jds::button>
