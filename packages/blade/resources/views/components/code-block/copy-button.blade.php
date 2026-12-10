@props(['code' => null])
<button {{ $attributes->class('jds-code-block__copy-button')->merge([
    'type' => 'button', 'aria-label' => '코드 복사', 'data-slot' => 'code-block-copy-button',
    'data-copy-code' => $code === null ? null : json_encode((string) $code, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE),
]) }}>
    <span class="jds-code-block__copy-icon" aria-hidden="true">
        <svg data-copy-icon width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M5.75 5.75V4A2.25 2.25 0 0 1 8 1.75h4A2.25 2.25 0 0 1 14.25 4v4A2.25 2.25 0 0 1 12 10.25h-1.75" />
            <rect x="1.75" y="5.75" width="8.5" height="8.5" rx="2.25" />
        </svg>
        <svg data-check-icon width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="m3.5 7.5 3.5 3.5 6-7" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </span>
</button>
<span class="jds-code-block__status" data-code-copy-status role="status"></span>
