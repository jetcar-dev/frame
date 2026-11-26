<x-jds::text-field name="feedback" style="max-width: 28rem;" full-width>
    <x-jds::label>Your Feedback</x-jds::label>
    <x-jds::input-group full-width>
        <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
        <x-jds::input-group.textarea rows="5" placeholder="Share your thoughts, suggestions, or issues..." />
    </x-jds::input-group>
    <x-jds::description>
        <span style="display: flex; justify-content: space-between;">
            Maximum 500 characters. <span id="feedback-count">0/500</span>
        </span>
    </x-jds::description>
    <x-jds::field-error>Feedback must be less than 500 characters</x-jds::field-error>
</x-jds::text-field>

<script>
    const feedback = document.querySelector('textarea[name="feedback"]');
    feedback.addEventListener('input', () => {
        document.getElementById('feedback-count').textContent = feedback.value.length + '/500';
        feedback.setAttribute('aria-invalid', String(feedback.value.length > 500));
    });
</script>
