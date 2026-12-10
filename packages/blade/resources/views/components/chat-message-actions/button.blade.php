@php($attributes = $buttonAttributes)
<x-jds::button :$size :$variant :$type :is-icon-only="$isIconOnly" :is-disabled="$isDisabled" :full-width="$fullWidth" :is-pending="$isPending" :loading-text="$loadingText" {{ $attributes }}>
    @if ($kind === 'copy')
        <span class="jds-chat-message-actions__copy-icon-motion" data-slot="chat-message-actions-copy-icon-motion" aria-hidden="true">
            <span data-copy-icon>
                @if ($slot->hasActualContent())
                    {{ $slot }}
                @else
                    <x-jds::chat-message-actions.copy-icon />
                @endif
            </span>
            <span data-copied-icon>
                @if (filled($copiedIcon))
                    {{ $copiedIcon }}
                @else
                    <x-jds::chat-message-actions.copied-icon />
                @endif
            </span>
        </span>
        <span class="jds-chat-message-actions__status" role="status" data-copy-status></span>
    @elseif ($slot->hasActualContent())
        {{ $slot }}
    @elseif ($kind !== null)
        @include('jds::components.chat-message-actions.icon', [
            'iconName' => $kind,
            'slot' => new \Illuminate\View\ComponentSlot(),
            'attributes' => new \Illuminate\View\ComponentAttributeBag(),
        ])
    @endif
</x-jds::button>
