<div style="width: min(100%, 28rem); display: grid; gap: .75rem;">
    @foreach (['100%', '83.3333%', '66.6667%', '100%', '50%'] as $width)
        <x-jds::skeleton style="width: {{ $width }}; height: 1rem;" />
    @endforeach
</div>
