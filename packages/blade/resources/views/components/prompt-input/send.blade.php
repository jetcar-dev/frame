@aware(['jdsPromptInput' => null])
@props(['variant' => 'primary', 'size' => null, 'isDisabled' => null, 'sendLabel' => '메시지 보내기', 'stopLabel' => '정지'])
@php
    $prompt = $jdsPromptInput?->__invoke();
    $status = $prompt?->status ?? 'ready';
    $hasValue = filled($prompt?->value);
    $running = $prompt?->running() ?? false;
    $sendWhileRunning = $running && ($prompt?->allowSubmitWhileRunning ?? false) && $hasValue;
    $stopping = $running && ! $sendWhileRunning && ($prompt?->stoppable ?? true);
    $blocked = $prompt?->isDisabled || $isDisabled === true || $attributes->has('disabled')
        || ($isDisabled !== false && ! $stopping && (! $hasValue || ($running && ! $sendWhileRunning)));
    $size ??= ($prompt?->layout ?? 'stacked') === 'stacked' ? 'md' : 'sm';
    $sendLabel = $attributes->get('aria-label', $sendLabel);
    $parts = $attributes->except(['aria-label', 'disabled', 'type'])->class('jds-prompt-input__send')->merge([
        'data-slot' => 'prompt-input-send',
        'data-status' => $status,
        'data-send-state' => $sendWhileRunning ? 'ready' : $status,
        'aria-label' => $stopping ? $stopLabel : $sendLabel,
        'data-send-label' => $sendLabel,
        'data-stop-label' => $stopLabel,
        'data-part-disabled' => $isDisabled === true || $attributes->has('disabled') ? 'true' : ($isDisabled === false ? 'false' : null),
    ]);
@endphp
<x-jds::button :$variant :$size :type="$stopping ? 'button' : 'submit'" :is-disabled="$blocked" is-icon-only :attributes="$parts">
    <span class="jds-prompt-input__send-state" data-send-icon="ready" aria-hidden="true">
        @if ($slot->hasActualContent())
            {{ $slot }}
        @else
            @include('jds::components.prompt-input.icon', ['icon' => 'send', 'iconClass' => 'jds-prompt-input__send-icon'])
        @endif
    </span>
    <span class="jds-prompt-input__send-state" data-send-icon="submitted" aria-hidden="true">
        <x-jds::spinner size="sm" color="current" aria-hidden="true" />
    </span>
    <span class="jds-prompt-input__send-state" data-send-icon="streaming" aria-hidden="true">
        @include('jds::components.prompt-input.icon', ['icon' => 'stop', 'iconClass' => 'jds-prompt-input__send-icon'])
    </span>
    <span class="jds-prompt-input__send-state" data-send-icon="error" aria-hidden="true">
        @include('jds::components.prompt-input.icon', ['icon' => 'error', 'iconClass' => 'jds-prompt-input__send-icon'])
    </span>
</x-jds::button>
