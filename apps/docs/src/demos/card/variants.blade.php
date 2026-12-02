<div>
    @foreach ([
        'transparent' => ['Transparent', 'Minimal prominence with transparent background', 'Use for less important content or nested cards'],
        'default' => ['Default', 'Standard card appearance (bg-surface)', 'The default card variant for most use cases'],
        'secondary' => ['Secondary', 'Medium prominence (bg-surface-secondary)', 'Use to draw moderate attention'],
        'tertiary' => ['Tertiary', 'Higher prominence (bg-surface-tertiary)', 'Use for primary or featured content'],
    ] as $variant => [$title, $description, $content])
        <x-jds::card :variant="$variant">
            <x-jds::card.header>
                <x-jds::card.title>{{ $title }}</x-jds::card.title>
                <x-jds::card.description>{{ $description }}</x-jds::card.description>
            </x-jds::card.header>
            <x-jds::card.content><p>{{ $content }}</p></x-jds::card.content>
        </x-jds::card>
    @endforeach
</div>
