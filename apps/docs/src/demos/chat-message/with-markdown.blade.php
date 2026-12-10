@php
    $answer = <<<'MARKDOWN'
Here is a concise answer with **markdown** support:

```ts
export type ChatStatus = "ready" | "streaming";
```

The UI stays presentation-only. Your SDK owns the message array.
MARKDOWN;
@endphp

<div style="display: flex; width: 100%; max-width: 714px; margin-inline: auto; flex-direction: column; gap: 2rem">
    <x-jds::chat-message.user>
        <x-jds::chat-message.bubble>
            <x-jds::chat-message.content>Show me markdown inside assistant messages.</x-jds::chat-message.content>
        </x-jds::chat-message.bubble>
    </x-jds::chat-message.user>

    <x-jds::chat-message.assistant>
        <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
        <x-jds::chat-message.body>
            <x-jds::chat-message.content>
                <x-jds::markdown :content="$answer" />
            </x-jds::chat-message.content>
        </x-jds::chat-message.body>
    </x-jds::chat-message.assistant>
</div>
