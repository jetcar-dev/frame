<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-message.content>Completed tool call with JSON args and result.</x-jds::chat-message.content>
        <x-jds::chat-tool
            state="output-available"
            tool-name="getWeather"
            trigger-prefix="Used tool:"
            args-text='{"city":"Paris"}'
            :output="['summary' => '18°C, partly cloudy']"
        />
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
