<x-jds::text-field name="email" type="email" class="custom-email-field">
    <x-jds::label>Email</x-jds::label>
    <x-jds::input placeholder="you@email.com" />
</x-jds::text-field>

<style>
    .custom-email-field { width: min(100%, 16rem); gap: .375rem; }

    .custom-email-field .jds-input {
        --field-border-width: 1px;
        --field-border: var(--border);
        --field-background: var(--surface);
    }
</style>
