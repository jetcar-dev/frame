@php
    $users = [
        ['sarahjones', 'Sarah Jones', 'blue'],
        ['alexmiller', 'Alex Miller', 'green'],
        ['davidkim', 'David Kim', 'purple'],
        ['ellagreen', 'Ella Green', 'orange'],
        ['miahernandez', 'Mia Hernandez', 'red'],
    ];
    $commands = [
        'summarize' => 'Summarize the current thread',
        'todo' => 'Add a todo list item',
        'explain' => 'Explain the selected code',
        'quote' => 'Insert a quote block',
        'test' => 'Run the test suite',
    ];
    $segments = [
        ['type' => 'text', 'text' => 'Ask '],
        ['type' => 'token', 'text' => '@sarahjones'],
        ['type' => 'text', 'text' => ' to review the release notes, then '],
        ['type' => 'token', 'text' => '/summarize'],
        ['type' => 'text', 'text' => ' the thread'],
    ];
@endphp
<div style="display:flex;align-items:flex-end;min-height:340px;width:100%;max-width:640px">
    <x-jds::prompt-input id="prompt-input-tokens">
        <x-jds::prompt-input.shell>
            <x-jds::prompt-input.tokens>
                <x-jds::prompt-input.content>
                    <x-jds::prompt-input.token-input :$segments placeholder="Ask anything — @ to mention, / for commands" aria-label="Message" />
                </x-jds::prompt-input.content>
                <x-jds::prompt-input.token-suggestions placement="top start">
                    @foreach ($users as [$username, $name, $color])
                        <x-jds::prompt-input.token-option :text="'@'.$username" trigger="@" :keywords="$name" :value="['kind' => 'user', 'username' => $username]">
                            <x-jds::avatar size="sm">
                                <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$color.'.jpg'" alt="" />
                                <x-jds::avatar.fallback>{{ mb_substr($name, 0, 1) }}</x-jds::avatar.fallback>
                            </x-jds::avatar>
                            <span style="display:flex;min-width:0;flex-direction:column">
                                {{ $name }}
                                <span style="color:var(--jds-muted);font-size:.75rem">{{ '@'.$username }}</span>
                            </span>
                        </x-jds::prompt-input.token-option>
                    @endforeach
                    @foreach ($commands as $name => $description)
                        <x-jds::prompt-input.token-option :text="'/'.$name" trigger="/" :value="['kind' => 'command', 'name' => $name]">
                            <span style="display:flex;min-width:0;flex-direction:column">
                                {{ '/'.$name }}
                                <span style="color:var(--jds-muted);font-size:.75rem">{{ $description }}</span>
                            </span>
                        </x-jds::prompt-input.token-option>
                    @endforeach
                </x-jds::prompt-input.token-suggestions>
            </x-jds::prompt-input.tokens>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-start>
                    <x-jds::prompt-input.action aria-label="Attach file" tooltip="Attach file">
                        <x-jds::chat-attachment.icon kind="paperclip" />
                    </x-jds::prompt-input.action>
                </x-jds::prompt-input.toolbar-start>
                <x-jds::prompt-input.toolbar-end>
                    <x-jds::prompt-input.send send-label="Send message" stop-label="Stop" />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
        <x-jds::prompt-input.footer>AI can make mistakes. Check important info.</x-jds::prompt-input.footer>
    </x-jds::prompt-input>
</div>

<script>
    const composer = document.getElementById('prompt-input-tokens');
    composer.onsubmit = event => {
        event.preventDefault();
        composer.tokens = [];
    };
</script>
