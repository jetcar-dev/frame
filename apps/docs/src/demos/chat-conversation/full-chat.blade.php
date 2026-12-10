@php
    $messages = [
        ['user', 'Build a settings page with profile and notifications.'],
        ['assistant', "Here is a **settings layout** outline with profile, notifications, and a danger zone section.\n\n- Profile card for avatar, display name, and email\n- Notification preferences grouped by channel\n- Danger zone with clear destructive affordances"],
        ['user', 'Add a compact version that works well in a dashboard drawer.'],
        ['assistant', 'For a drawer, I would reduce section padding, keep labels visible, and move destructive actions behind a confirmation step. The same components can stay responsive with container width constraints.'],
    ];
    $reply = 'This is a mocked assistant reply rendered with Frame AI components.';
@endphp

<div style="display: flex; width: 100%; height: 640px; flex-direction: column">
    <x-jds::chat-conversation id="conversation" aria-label="Conversation" aria-busy="false">
        <x-jds::chat-conversation.content id="conversation-messages" style="max-width: 714px; gap: 2rem; padding: 2rem 1rem">
            @foreach ($messages as [$role, $text])
                @if ($role === 'user')
                    <x-jds::chat-message.user>
                        <x-jds::chat-message.bubble>
                            <x-jds::chat-message.content>{{ $text }}</x-jds::chat-message.content>
                        </x-jds::chat-message.bubble>
                    </x-jds::chat-message.user>
                @else
                    @php($answerId = 'conversation-answer-'.$loop->index)
                    <x-jds::chat-message.assistant>
                        <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
                        <x-jds::chat-message.body>
                            @if ($loop->index === 1)
                                <x-jds::reasoning :default-expanded="true" duration="3s">
                                    <x-jds::reasoning.trigger />
                                    <x-jds::reasoning.content>
                                        <x-jds::chain-of-thought>
                                            <x-jds::chain-of-thought.step status="complete">
                                                <x-jds::chain-of-thought.step-title>Read requirements</x-jds::chain-of-thought.step-title>
                                                <x-jds::chain-of-thought.step-description>
                                                    Mapped profile, notifications, and danger-zone sections to a settings layout.
                                                </x-jds::chain-of-thought.step-description>
                                            </x-jds::chain-of-thought.step>
                                            <x-jds::chain-of-thought.step status="complete">
                                                <x-jds::chain-of-thought.step-title>Plan responsive behavior</x-jds::chain-of-thought.step-title>
                                                <x-jds::chain-of-thought.step-description>
                                                    Kept the same structure usable in both full-page and drawer layouts.
                                                </x-jds::chain-of-thought.step-description>
                                            </x-jds::chain-of-thought.step>
                                        </x-jds::chain-of-thought>
                                    </x-jds::reasoning.content>
                                </x-jds::reasoning>
                            @endif
                            <x-jds::chat-message.content :id="$answerId">
                                <x-jds::markdown :content="$text" />
                            </x-jds::chat-message.content>
                            <x-jds::chat-message-actions>
                                <x-jds::chat-message-actions.copy :copy-target="$answerId" aria-label="Copy" tooltip="Copy" />
                                <x-jds::chat-message-actions.regenerate aria-label="Regenerate" tooltip="Regenerate" />
                            </x-jds::chat-message-actions>
                        </x-jds::chat-message.body>
                    </x-jds::chat-message.assistant>
                @endif
            @endforeach
        </x-jds::chat-conversation.content>
    </x-jds::chat-conversation>

    <div style="box-sizing: border-box; width: 100%; max-width: 714px; flex: none; margin-inline: auto; padding: .75rem 1rem 1rem">
        <x-jds::prompt-input id="conversation-prompt">
            <x-jds::prompt-input.shell>
                <x-jds::prompt-input.content>
                    <x-jds::prompt-input.textarea placeholder="What do you want to know?" aria-label="Message" />
                </x-jds::prompt-input.content>
                <x-jds::prompt-input.toolbar>
                    <x-jds::prompt-input.toolbar-end>
                        <x-jds::prompt-input.send />
                    </x-jds::prompt-input.toolbar-end>
                </x-jds::prompt-input.toolbar>
            </x-jds::prompt-input.shell>
            <x-jds::prompt-input.footer>AI can make mistakes. Check important info.</x-jds::prompt-input.footer>
        </x-jds::prompt-input>
    </div>
</div>

<template id="conversation-user-message">
    <x-jds::chat-message.user>
        <x-jds::chat-message.bubble>
            <x-jds::chat-message.content data-message-text />
        </x-jds::chat-message.bubble>
    </x-jds::chat-message.user>
</template>

<template id="conversation-assistant-message">
    <x-jds::chat-message.assistant>
        <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
        <x-jds::chat-message.body>
            <x-jds::chat-message.content>
                <x-jds::markdown :content="$reply" />
            </x-jds::chat-message.content>
            <x-jds::chat-message-actions>
                <x-jds::chat-message-actions.copy :copy-text="$reply" aria-label="Copy" tooltip="Copy" />
                <x-jds::chat-message-actions.regenerate aria-label="Regenerate" tooltip="Regenerate" />
            </x-jds::chat-message-actions>
        </x-jds::chat-message.body>
    </x-jds::chat-message.assistant>
</template>

<script>
    (() => {
        const conversation = document.getElementById('conversation');
        const messages = document.getElementById('conversation-messages');
        const form = document.getElementById('conversation-prompt');
        const userMessage = document.getElementById('conversation-user-message');
        const assistantMessage = document.getElementById('conversation-assistant-message');
        let streamingTimer;
        let replyTimer;

        function reset() {
            clearTimeout(streamingTimer);
            clearTimeout(replyTimer);
            conversation.busy = false;
            form.status = 'ready';
        }

        form.onsubmit = event => {
            event.preventDefault();
            const text = form.value.trim();
            if (!text || form.status !== 'ready') return;

            const message = userMessage.content.cloneNode(true);
            message.querySelector('[data-message-text]').textContent = text;
            messages.append(message);
            conversation.scrollToBottom();
            form.value = '';
            form.status = 'submitted';

            streamingTimer = setTimeout(() => {
                conversation.busy = true;
                form.status = 'streaming';
            }, 300);
            replyTimer = setTimeout(() => {
                messages.append(assistantMessage.content.cloneNode(true));
                reset();
            }, 1200);
        };

        form.addEventListener('stop', reset);
        window.addEventListener('pagehide', reset, {once: true});
    })();
</script>
