<div style="display:grid; gap:1.5rem; max-inline-size:100%">
    <div style="display:grid; gap:.5rem">
        <strong style="font-size:.75rem; line-height:1rem; color:var(--jds-muted)">Ripple</strong>
        <div style="display:flex; flex-wrap:wrap; gap:.75rem; align-items:center">
            <x-jds::button variant="primary" style="position:relative; overflow:hidden">
                Primary
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
            <x-jds::button variant="secondary" style="position:relative; overflow:hidden">
                Secondary
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
            <x-jds::button variant="outline" style="position:relative; overflow:hidden">
                Outline
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
        </div>
    </div>
    <div style="display:grid; gap:.5rem">
        <strong style="font-size:.75rem; line-height:1rem; color:var(--jds-muted)">Highlight</strong>
        <div style="display:flex; flex-wrap:wrap; gap:.75rem; align-items:center">
            <x-jds::button variant="primary" style="position:relative; overflow:hidden">
                Primary
                <x-jds::pressable-feedback.highlight />
            </x-jds::button>
            <x-jds::button variant="secondary" style="position:relative; overflow:hidden">
                Secondary
                <x-jds::pressable-feedback.highlight />
            </x-jds::button>
            <x-jds::button variant="outline" style="position:relative; overflow:hidden">
                Outline
                <x-jds::pressable-feedback.highlight />
            </x-jds::button>
        </div>
    </div>
    <div style="display:grid; gap:.5rem">
        <strong style="font-size:.75rem; line-height:1rem; color:var(--jds-muted)">Hold Confirm</strong>
        <div style="display:flex; flex-wrap:wrap; gap:.75rem; align-items:center">
            <x-jds::button variant="primary" style="position:relative; overflow:hidden">
                Primary
                <x-jds::pressable-feedback.hold-confirm style="background:var(--jds-accent); color:var(--jds-accent-foreground)">Primary</x-jds::pressable-feedback.hold-confirm>
            </x-jds::button>
            <x-jds::button variant="secondary" style="position:relative; overflow:hidden">
                Secondary
                <x-jds::pressable-feedback.hold-confirm style="background:var(--jds-accent-soft); color:var(--jds-accent-soft-foreground)">Secondary</x-jds::pressable-feedback.hold-confirm>
            </x-jds::button>
            <x-jds::button variant="outline" style="position:relative; overflow:hidden">
                Outline
                <x-jds::pressable-feedback.hold-confirm style="background:var(--jds-danger); color:var(--jds-danger-foreground)">Outline</x-jds::pressable-feedback.hold-confirm>
            </x-jds::button>
        </div>
    </div>
    <div style="display:grid; gap:.5rem">
        <strong style="font-size:.75rem; line-height:1rem; color:var(--jds-muted)">Progress Feedback</strong>
        <div style="display:flex; flex-wrap:wrap; gap:.75rem; align-items:center">
            <x-jds::button variant="primary" style="position:relative; overflow:hidden">
                Primary
                <x-jds::pressable-feedback.progress-feedback style="background:var(--jds-accent); color:var(--jds-accent-foreground)">Primary</x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
            <x-jds::button variant="secondary" style="position:relative; overflow:hidden">
                Secondary
                <x-jds::pressable-feedback.progress-feedback style="background:var(--jds-accent-soft); color:var(--jds-accent-soft-foreground)">Secondary</x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
            <x-jds::button variant="outline" style="position:relative; overflow:hidden">
                Outline
                <x-jds::pressable-feedback.progress-feedback style="background:var(--jds-danger); color:var(--jds-danger-foreground)">Outline</x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
        </div>
    </div>
</div>
