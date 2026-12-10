<div style="display: grid; justify-content: start; gap: 12px; font-size: 1.5rem; font-weight: 600; line-height: 2rem;">
    @foreach (['auto', 'always', 'exceptZero', 'never'] as $sign)
        <div style="display: flex; flex-wrap: wrap; align-items: baseline; gap: 16px;">
            <span style="font-size: .875rem; width: 6em; color: var(--jds-muted);">{{ $sign }}</span>
            @foreach ([42, 0, -42] as $value)
                <x-jds::number-value :value="$value" :sign-display="$sign" />
            @endforeach
        </div>
    @endforeach
</div>
