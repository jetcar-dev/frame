@props([
    'state' => 'output-available',
    'toolName' => null,
    'triggerPrefix' => null,
    'input' => null,
    'argsText' => null,
    'output' => null,
    'errorText' => null,
    'open' => false,
    'disabled' => false,
    'approveLabel' => '승인',
    'rejectLabel' => '거절',
])

@php
    $states = [
        'input-streaming' => 'streaming',
        'input-available' => 'running',
        'output-available' => 'complete',
        'output-error' => 'error',
        'requires-action' => 'requires-action',
    ];
    $state = isset($states[$state]) ? $state : 'output-available';
    $expandable = $slot->hasActualContent() || $argsText !== null || $input !== null
        || $output !== null || filled($errorText) || $state === 'requires-action';
    $disabled = $disabled === '' || filter_var($disabled, FILTER_VALIDATE_BOOLEAN);
    $open = $open === '' || filter_var($open, FILTER_VALIDATE_BOOLEAN);
    $tag = $expandable && ! $disabled ? 'details' : 'div';
    $triggerTag = $tag === 'details' ? 'summary' : 'div';
    $triggerAttributes = isset($trigger) ? $trigger->attributes : new \Illuminate\View\ComponentAttributeBag;
@endphp

<{{ $tag }} {{ $attributes->class(['jds-chat-tool', 'jds-chat-tool--'.$states[$state]])->merge([
    'data-slot' => 'chat-tool',
    'data-state' => $state,
    'data-active' => in_array($state, ['input-streaming', 'input-available'], true) ? 'true' : null,
    'data-expandable' => $expandable ? 'true' : null,
    'data-disabled' => $disabled || ! $expandable ? 'true' : null,
    'open' => $tag === 'details' && $open,
]) }}>
    <{{ $triggerTag }} {{ $triggerAttributes->class('jds-chat-tool__trigger')->merge([
        'data-slot' => 'chat-tool-trigger',
        'data-expandable' => $tag === 'div' ? 'false' : null,
        'data-disabled' => $disabled || ! $expandable ? 'true' : null,
    ]) }}>
        <span class="jds-chat-tool__trigger-label">
            <x-jds::text-shimmer class="jds-chat-tool__shimmer">
                @isset($trigger)
                    {{ $trigger }}
                @else
                    <x-jds::chat-tool.status-icon />
                    <span class="jds-chat-tool__trigger-label">
                        {{ $triggerPrefix }} <span class="jds-chat-tool__trigger-name">{{ $toolName }}</span>
                    </span>
                @endisset
            </x-jds::text-shimmer>
        </span>
        @if ($tag === 'details')
            @include('jds::components.chat-tool.indicator', ['block' => 'chat-tool'])
        @endif
    </{{ $triggerTag }}>

    @if ($tag === 'details')
        <div class="jds-chat-tool__content" data-slot="chat-tool-content">
            <div class="jds-chat-tool__content-body">
                @if ($slot->hasActualContent())
                    {{ $slot }}
                @else
                    @if ($argsText !== null || $input !== null)
                        <x-jds::chat-tool.args :input="$argsText ?? $input" />
                    @endif
                    @if ($output !== null)
                        <x-jds::chat-tool.result :value="$output" />
                    @endif
                    @if (filled($errorText))
                        <x-jds::chat-tool.error :$errorText />
                    @endif
                    @if ($state === 'requires-action')
                        <x-jds::chat-tool.approval :$approveLabel :$rejectLabel />
                    @endif
                @endif
            </div>
        </div>
    @endif
</{{ $tag }}>
