<li {{ $attributes->class('jds-chain-of-thought__step')->merge([
    'data-slot' => 'chain-of-thought-step', 'data-status' => $displayStatus,
    'data-step-status' => $status, 'aria-current' => $displayStatus === 'active' ? 'step' : null,
    'hidden' => $suppressed,
    'data-suppressed' => $suppressed ? 'true' : null,
    'data-was-hidden' => $suppressed && $attributes->get('hidden') ? 'true' : null,
]) }}>
    <span class="jds-chain-of-thought__step-indicator" data-slot="chain-of-thought-step-indicator" @if($displayStatus) data-status="{{ $displayStatus }}" @endif aria-hidden="true">
        <span class="jds-chain-of-thought__step-mark" data-slot="chain-of-thought-step-mark">
            <span class="jds-chain-of-thought__step-glyph jds-chain-of-thought__step-glyph--none"></span>
            <span class="jds-chain-of-thought__step-glyph jds-chain-of-thought__step-glyph--complete">
                @if($indicator?->hasActualContent())
                    {{ $indicator }}
                @else
                    <svg aria-hidden="true" class="jds-chain-of-thought__step-check" data-slot="chain-of-thought-check" fill="none" viewBox="0 0 10 10"><path d="M2.5 5.25l1.75 1.75 3.25-3.75" stroke="currentColor" /></svg>
                @endif
            </span>
            <span class="jds-chain-of-thought__step-glyph jds-chain-of-thought__step-glyph--active"><svg class="jds-chain-of-thought__ring" aria-hidden="true" focusable="false" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10" opacity=".2" /><path d="M22 12A10 10 0 0 1 11.71 22" stroke-linecap="round" /></g></svg></span>
            <span class="jds-chain-of-thought__step-glyph jds-chain-of-thought__step-glyph--error"><svg aria-hidden="true" class="jds-chain-of-thought__step-cross" data-slot="chain-of-thought-cross" fill="none" viewBox="0 0 10 10"><path d="M3 3l4 4m0-4l-4 4" stroke="currentColor" /></svg></span>
            <span class="jds-chain-of-thought__step-glyph jds-chain-of-thought__step-glyph--interrupted"></span>
            <svg aria-hidden="true" class="jds-chain-of-thought__step-glyph jds-chain-of-thought__step-glyph--pending" data-slot="chain-of-thought-pending" fill="none" viewBox="0 0 18 18"><circle cx="9" cy="9" pathLength="20" r="6.25" stroke="currentColor" /></svg>
        </span>
    </span>
    <div class="jds-chain-of-thought__step-body" data-slot="chain-of-thought-step-body">
        <span class="jds-chain-of-thought__step-status" data-slot="chain-of-thought-step-status" @if(!$displayStatus) hidden @endif>{{ $statusLabel }}</span>
        {{ $slot }}
    </div>
</li>
