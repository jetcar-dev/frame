<x-jds::text-field name="email" style="width: min(100%, 20rem);">
    <x-jds::label>Work email</x-jds::label>
    <x-jds::input-group class="work-email-group">
        <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
        <x-jds::input-group.input placeholder="you@company.com" />
    </x-jds::input-group>
</x-jds::text-field>

<style>
    .work-email-group {
        --jds-field-radius: .75rem;
        --jds-field-border-width: 1px;
        --jds-field-border: color-mix(in oklab, var(--jds-border) 80%, transparent);
        --jds-field-background: var(--jds-default);
    }
</style>
