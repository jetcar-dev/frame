@php($favicon = 'https://www.google.com/s2/favicons?domain_url=https://react.dev&sz=64')
<x-jds::chat-source href="https://react.dev" enable-preview>
    <x-jds::chat-source.trigger>
        <x-jds::chat-source.icon :favicon-url="$favicon" />
        <x-jds::chat-source.title>React docs</x-jds::chat-source.title>
    </x-jds::chat-source.trigger>
    <x-jds::chat-source.preview>
        <span style="display:flex;max-width:18rem;flex-direction:column;gap:.5rem;font-size:.875rem;line-height:1.25rem">
            <span style="display:flex;align-items:center;gap:.5rem">
                <x-jds::chat-source.icon :favicon-url="$favicon" />
                <span style="color:var(--jds-foreground);font-weight:500">react.dev</span>
            </span>
            <span style="color:var(--jds-muted)">Official React documentation for learning modern React patterns.</span>
        </span>
    </x-jds::chat-source.preview>
</x-jds::chat-source>
