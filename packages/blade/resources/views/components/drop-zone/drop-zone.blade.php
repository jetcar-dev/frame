<div {{ $attributes->class('jds-drop-zone')->merge(['data-slot' => 'drop-zone', 'data-max-size' => $maxSize]) }}>
    @if ($slot->isEmpty())
        <x-jds::drop-zone.area>
            <x-jds::drop-zone.icon />
            <x-jds::drop-zone.label>{{ $label }}</x-jds::drop-zone.label>
            @if (filled($description))<x-jds::drop-zone.description>{{ $description }}</x-jds::drop-zone.description>@endif
            <x-jds::drop-zone.trigger>{{ $buttonLabel }}</x-jds::drop-zone.trigger>
        </x-jds::drop-zone.area>
    @else
        {{ $slot }}
    @endif
    @if (! $jdsDropZone()->hasInput)<x-jds::drop-zone.input />@endif
    @if ($showFiles && ! $jdsDropZone()->hasFileList)<x-jds::drop-zone.file-list hidden />@endif
    <p class="jds-drop-zone__error" data-drop-zone-error role="alert" hidden></p>
    <span class="jds-drop-zone__sr-only" data-drop-zone-announcement role="status" aria-live="polite"></span>
    <template data-drop-zone-item-template>
        @isset($file)
            {{ $file }}
        @else
        <x-jds::drop-zone.file-item>
            <x-jds::drop-zone.file-format-icon />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name />
                <x-jds::drop-zone.file-meta />
                <x-jds::drop-zone.file-progress />
                <x-jds::button size="sm" variant="danger-soft" class="jds-drop-zone__retry-button" data-drop-zone-retry hidden>Try again</x-jds::button>
            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
        @endisset
    </template>
    <template data-drop-zone-status-template>
        <span class="jds-drop-zone__file-status"><span data-drop-zone-separator> | </span><x-jds::drop-zone.glyph name="upload" data-drop-zone-uploading hidden /><x-jds::drop-zone.glyph name="success" data-drop-zone-success hidden /><x-jds::drop-zone.glyph name="failed" data-drop-zone-failed hidden /><span data-drop-zone-status-text></span></span>
    </template>
</div>
