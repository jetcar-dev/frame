@aware(['jdsChatSource' => null])
@props(['title' => null, 'description' => null, 'placement' => 'top', 'offset' => 8, 'shouldFlip' => true])
@php
    $source = $jdsChatSource?->__invoke();
@endphp
@if ($source?->enablePreview)
    @php
        $title ??= $source->title;
        $description ??= $source->description;
        $placement = in_array($placement, ['top', 'right', 'bottom', 'left'], true) ? $placement : 'top';
    @endphp
    <span {{ $attributes->class('jds-chat-source__preview')->merge([
        'id' => 'jds-chat-source-preview-'.\Illuminate\Support\Str::uuid(),
        'popover' => 'manual',
        'role' => 'dialog',
        'aria-label' => $source->label(),
        'tabindex' => '-1',
        'data-offset' => $offset,
        'data-preferred-placement' => $placement,
        'data-should-flip' => $shouldFlip ? 'true' : 'false',
        'data-slot' => 'chat-source-preview',
    ]) }}>
        @if ($slot->hasActualContent())
            {{ $slot }}
        @else
            <a class="jds-chat-source__preview-link" href="{{ $source->href }}" target="_blank" rel="noopener noreferrer">
                <span class="jds-chat-source__preview-header">
                    <x-jds::chat-source.icon />
                    <span class="jds-chat-source__preview-domain">{{ $source->domain }}</span>
                </span>
                @if (filled($title))
                    <span class="jds-chat-source__preview-title">{{ $title }}</span>
                @endif
                @if (filled($description))
                    <span class="jds-chat-source__preview-description">{{ $description }}</span>
                @endif
            </a>
        @endif
    </span>
@endif
