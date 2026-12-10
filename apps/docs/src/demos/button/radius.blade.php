<div style="display: flex; flex-wrap: wrap; gap: .75rem;">
    <x-jds::button variant="outline">기본값 (lg)</x-jds::button>
    @foreach (['none', 'sm', 'md', 'lg'] as $radius)
        <x-jds::button variant="outline" :radius="$radius">{{ $radius }}</x-jds::button>
    @endforeach
</div>
