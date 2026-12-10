<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr)); align-items: start; gap: 1.5rem; width: min(100%, 32rem);">
    <div style="display: grid; gap: .75rem;">
        <span>모서리 비교</span>
        <x-jds::input variant="outline" full-width aria-label="기본 모서리" placeholder="기본값 (md)" />
        @foreach (['none', 'sm', 'md', 'lg'] as $radius)
            <x-jds::input variant="outline" :radius="$radius" full-width
                :aria-label="'모서리 '.$radius" :placeholder="'radius='.$radius" />
        @endforeach
    </div>
    <div style="display: grid; gap: .75rem;">
        <span>크기 비교</span>
        @foreach (['sm', 'md', 'lg'] as $size)
            <x-jds::input variant="outline" :size="$size" full-width
                :aria-label="'입력 크기 '.$size" :placeholder="'size='.$size" />
        @endforeach
    </div>
</div>
