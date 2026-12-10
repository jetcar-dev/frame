<div class="loader-gallery">
    @foreach ([
        'ring' => 'Loading', 'classic' => 'Fetching', 'dots' => 'Preparing', 'pulse' => 'Connecting',
        'scan' => 'Reading a file', 'grid' => 'Working through steps', 'shuffle' => 'Organizing', 'wave' => 'Listening',
        'sparkle' => 'Thinking', 'atom' => 'Reasoning', 'morph' => 'Shaping a plan', 'helix' => 'Planning',
        'twist' => 'Solving', 'infinity' => 'Open-ended thinking',
    ] as $variant => $status)
        <div>
            <x-jds::loader :$variant size="lg" :aria-label="$status" />
            <code>{{ $variant }}</code>
        </div>
    @endforeach
</div>
<style>
    .loader-gallery { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1.5rem; max-width:100%; }
    .loader-gallery > div { display:grid; justify-items:center; gap:.5rem; }
    .loader-gallery code { color:var(--jds-muted); font-family:var(--jds-font-mono); font-size:.75rem; line-height:1rem; }
    @media (min-width:40rem) { .loader-gallery { grid-template-columns:repeat(7,minmax(0,1fr)); } }
</style>
