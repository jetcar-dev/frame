@props(['open' => false, 'label' => '도구 호출'])

@php
    $open = $open === '' || filter_var($open, FILTER_VALIDATE_BOOLEAN);
    $triggerAttributes = isset($trigger) ? $trigger->attributes : new \Illuminate\View\ComponentAttributeBag;
@endphp

<details {{ $attributes->class('jds-chat-tool-group')->merge(['data-slot' => 'chat-tool-group', 'open' => $open]) }}>
    <summary {{ $triggerAttributes->class('jds-chat-tool-group__trigger')->merge(['data-slot' => 'chat-tool-group-trigger']) }}>
        <span class="jds-chat-tool-group__trigger-label">{{ $trigger ?? $label }}</span>
        @include('jds::components.chat-tool.indicator', ['block' => 'chat-tool-group'])
    </summary>
    <div class="jds-chat-tool-group__content" data-slot="chat-tool-group-content">
        <div class="jds-chat-tool-group__content-body">{{ $slot }}</div>
    </div>
</details>
