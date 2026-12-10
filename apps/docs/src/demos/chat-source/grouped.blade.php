@php
    $sources = [
        ['href' => 'https://frame.jetcar.co.kr', 'title' => 'Frame'],
        ['href' => 'https://react.dev', 'title' => 'React'],
        ['href' => 'https://tailwindcss.com', 'title' => 'Tailwind CSS'],
    ];
@endphp
<x-jds::chat-sources>
    <x-jds::chat-sources.trigger>
        <span style="display:inline-flex">
            @foreach ($sources as $source)
                <img
                    src="https://www.google.com/s2/favicons?domain_url={{ rawurlencode($source['href']) }}&amp;sz=64"
                    alt=""
                    style="box-sizing:border-box;width:20px;height:20px;border:1px solid var(--jds-background);border-radius:50%;object-fit:cover;margin-inline-start:{{ $loop->first ? '0' : '-6px' }}"
                />
            @endforeach
        </span>
        {{ count($sources) }} sources
    </x-jds::chat-sources.trigger>
    <x-jds::chat-sources.content>
        <x-jds::chat-sources.list>
            @foreach ($sources as $source)
                <x-jds::chat-source
                    :href="$source['href']"
                    :title="$source['title']"
                    :favicon-url="'https://www.google.com/s2/favicons?domain_url='.rawurlencode($source['href']).'&sz=64'"
                />
            @endforeach
        </x-jds::chat-sources.list>
    </x-jds::chat-sources.content>
</x-jds::chat-sources>
