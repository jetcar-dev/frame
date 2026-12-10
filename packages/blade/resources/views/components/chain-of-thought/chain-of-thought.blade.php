@aware(['jdsReasoning' => null])
@php($runStatus = $status ?? $jdsReasoning?->__invoke()->status ?? 'complete')
<ol {{ $attributes->class('jds-chain-of-thought')->merge([
    'data-slot' => 'chain-of-thought', 'role' => 'list', 'data-status' => $runStatus,
    'data-status-explicit' => $status !== null ? 'true' : null,
    'data-status-labels' => $statusLabels ? json_encode($statusLabels, JSON_UNESCAPED_UNICODE) : null,
]) }}><template data-chain-of-thought-step-template>{{ $stepTemplate() }}</template>{{ $renderSteps($slot, $runStatus) }}</ol>
