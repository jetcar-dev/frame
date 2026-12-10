@php
    $icons = [
        'search' => 'M7 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm4-1 3 3',
        'add' => 'M8 3v10M3 8h10',
        'email' => 'M2 4h12v8H2zM2 4l6 4 6-4',
        'delete' => 'M2 4h12M6 4V2h4v2M4 4l1 10h6l1-10M7 7v4m2-4v4',
    ];
@endphp
<div style="display:grid; gap:1.5rem; max-inline-size:100%">
    <div style="display:flex; flex-wrap:wrap; gap:.75rem">
        @foreach (['primary', 'secondary', 'tertiary', 'outline', 'ghost', 'danger'] as $variant)
            <x-jds::button :variant="$variant" class="jds-pressable-feedback">
                {{ ucfirst($variant) }}
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
        @endforeach
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:.75rem">
        @foreach ([['primary', 'Search', 'search'], ['secondary', 'Add Member', 'add'], ['tertiary', 'Email', 'email'], ['danger', 'Delete', 'delete']] as [$variant, $label, $icon])
            <x-jds::button :variant="$variant" class="jds-pressable-feedback">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$icon] }}" /></svg>
                {{ $label }}
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
        @endforeach
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:.75rem">
        @foreach ([['tertiary', '검색', 'search'], ['secondary', '멤버 추가', 'add'], ['danger', '삭제', 'delete']] as [$variant, $label, $icon])
            <x-jds::button :variant="$variant" :aria-label="$label" class="jds-pressable-feedback" is-icon-only>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$icon] }}" /></svg>
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
        @endforeach
    </div>
</div>
