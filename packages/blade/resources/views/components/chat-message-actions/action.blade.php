@php
    $propAttributes = ['is-icon-only', 'is-disabled', 'full-width', 'is-pending', 'loading-text', 'copy-target', 'copy-text', 'is-copied'];
    foreach ($propAttributes as $propAttribute) {
        if ($attributes->has($propAttribute)) {
            $propName = \Illuminate\Support\Str::camel($propAttribute);
            $$propName ??= $attributes->get($propAttribute);
        }
    }
@endphp
@props([
    'kind' => null, 'tooltip' => null, 'size' => 'sm', 'variant' => 'ghost',
    'type' => 'button', 'isIconOnly' => true, 'isDisabled' => null,
    'fullWidth' => null, 'isPending' => false, 'loadingText' => null,
    'copyTarget' => null, 'copyText' => null, 'isCopied' => null, 'copiedIcon' => null,
])
@php
    $defaultName = match ($kind) {
        'copy' => '복사',
        'thumbs-up' => '좋은 응답',
        'thumbs-down' => '아쉬운 응답',
        'regenerate' => '다시 생성',
        'menu' => '추가 작업',
        default => null,
    };
    $buttonAttributes = $attributes->class('jds-chat-message__action')->merge([
        'aria-label' => $defaultName ?? $tooltip,
        'data-slot' => 'chat-message-action',
        'data-chat-action' => $kind,
        'data-copy-target' => $kind === 'copy' ? $copyTarget : null,
        'data-copy-text' => $kind === 'copy' ? $copyText : null,
        'data-copied' => $kind === 'copy' && $isCopied ? 'true' : null,
        'data-copy-controlled' => $kind === 'copy' && $isCopied !== null ? 'true' : null,
    ]);
@endphp
@if (filled($tooltip))
    <x-jds::tooltip :delay="0">
        @include('jds::components.chat-message-actions.button')
        <x-jds::tooltip.content as="span">{{ $tooltip }}</x-jds::tooltip.content>
    </x-jds::tooltip>
@else
    @include('jds::components.chat-message-actions.button')
@endif
