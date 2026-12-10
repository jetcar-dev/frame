<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 11rem), 1fr)); gap: 1rem; width: min(100%, 26rem);">
    @foreach (['primary', 'secondary', 'outline', 'bordered'] as $variant)
        <div style="display: grid; gap: .375rem; min-width: 0;">
            <x-jds::label :for="'input-variant-'.$variant">{{ ucfirst($variant) }}</x-jds::label>
            <x-jds::input :variant="$variant" :id="'input-variant-'.$variant" full-width placeholder="내용을 입력하세요" />
        </div>
    @endforeach
</div>
