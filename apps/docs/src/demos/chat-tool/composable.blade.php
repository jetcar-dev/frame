<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-tool state="output-available" tool-name="getWeather">
            <x-slot:trigger>
                <x-jds::chat-tool.status-icon />
                Used tool: <strong>getWeather</strong>
            </x-slot:trigger>
            <x-jds::chat-tool.args :input="['city' => 'Paris']" label="Parameters" />
            <x-jds::chat-tool.result :value="['summary' => '18°C, partly cloudy']" label="Result" />
        </x-jds::chat-tool>
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
