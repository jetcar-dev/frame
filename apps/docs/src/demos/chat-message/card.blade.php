<div style="display: flex; width: 100%; max-width: 714px; margin-inline: auto; flex-direction: column; gap: 2rem">
    <x-jds::chat-message.user>
        <x-jds::chat-message.bubble>
            <x-jds::chat-message.content>What changed in Tailwind CSS v4.0?</x-jds::chat-message.content>
        </x-jds::chat-message.bubble>
    </x-jds::chat-message.user>

    <x-jds::chat-message.assistant variant="card">
        <x-jds::reasoning duration="6s">
            <x-jds::reasoning.trigger />
            <x-jds::reasoning.content>
                <x-jds::chain-of-thought>
                    <x-jds::chain-of-thought.step status="complete">
                        <x-jds::chain-of-thought.step-title>Read the release post</x-jds::chain-of-thought.step-title>
                    </x-jds::chain-of-thought.step>
                    <x-jds::chain-of-thought.step status="complete">
                        <x-jds::chain-of-thought.step-title>Checked the upgrade guide</x-jds::chain-of-thought.step-title>
                    </x-jds::chain-of-thought.step>
                </x-jds::chain-of-thought>
            </x-jds::reasoning.content>
        </x-jds::reasoning>
        <x-jds::chat-message.content>
            Tailwind CSS v4.0 ships a faster engine, CSS-first configuration with @theme, and automatic content detection.
        </x-jds::chat-message.content>
        <x-jds::separator style="margin-block-start: .25rem" />
        <x-jds::chat-sources.list>
            <x-jds::chat-source href="https://tailwindcss.com/blog/tailwindcss-v4" title="Tailwind – Blog" />
            <x-jds::chat-source href="https://tailwindcss.com/docs/upgrade-guide" title="Tailwind – Docs" />
        </x-jds::chat-sources.list>
    </x-jds::chat-message.assistant>
</div>
