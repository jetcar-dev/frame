<div {{ $fieldAttributes() }}>
    {{ $fieldContent($slot) }}
    <input type="hidden" data-jds-number-field-value {{ $submissionAttributes() }}>
    <span class="jds-number-field__announcement" data-jds-number-field-announcement role="status"></span>
</div>
