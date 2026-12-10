@props(['placement' => 'top end', 'offset' => 8, 'containerPadding' => 12, 'shouldFlip' => true])

<x-jds::popover.content
    class="jds-model-selector__popover"
    :attributes="$attributes"
    :$placement :$offset :$containerPadding :$shouldFlip
    data-model-selector-popover
>
    <div class="jds-model-selector__dialog" data-slot="popover-dialog">
        @if ($slot->hasActualContent())
            {{ $slot }}
        @else
            <x-jds::model-selector.list />
            <x-jds::model-selector.effort />
            <x-jds::model-selector.detail />
        @endif
    </div>
</x-jds::popover.content>
