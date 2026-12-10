@php
    $sources = [
        ['href' => 'https://frame.jetcar.co.kr', 'title' => 'Frame'],
        ['href' => 'https://react.dev', 'title' => 'React'],
        ['href' => 'https://tailwindcss.com', 'title' => 'Tailwind CSS'],
        ['href' => 'https://developer.mozilla.org', 'title' => 'MDN'],
        ['href' => 'https://web.dev', 'title' => 'web.dev'],
    ];
@endphp
<x-jds::chat-sources.list :max-visible="3">
    @foreach ($sources as $source)
        <x-jds::chat-source
            :href="$source['href']"
            :title="$source['title']"
            :favicon-url="'https://www.google.com/s2/favicons?domain_url='.rawurlencode($source['href']).'&sz=64'"
        />
    @endforeach
</x-jds::chat-sources.list>
