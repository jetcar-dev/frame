<div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; inline-size:min(100%,31.25rem)">
    <article style="grid-column:1/-1; position:relative; display:flex; flex-direction:column; justify-content:space-between; box-sizing:border-box; min-block-size:13.75rem; padding:1rem; overflow:hidden; border-radius:calc(var(--jds-radius) * 3); color:var(--jds-surface-foreground); background:var(--jds-surface-secondary)">
        <div style="z-index:1; display:grid; gap:.25rem">
            <strong style="font-size:.75rem; line-height:1rem">NEO</strong>
            <span style="font-size:1.25rem; line-height:1.5rem">Home Robot</span>
        </div>
        <svg aria-hidden="true" viewBox="0 0 160 144" width="160" height="144" style="position:absolute; inset:50% auto auto 50%; transform:translate(-50%,-50%); color:var(--jds-muted)">
            <path fill="var(--jds-surface-tertiary)" stroke="currentColor" stroke-width="2" d="M50 18a30 30 0 0 1 60 0v28a20 20 0 0 1-20 20H70a20 20 0 0 1-20-20V18Zm-9 91a39 39 0 0 1 78 0v20H41v-20Z"/>
            <path d="M69 41h22m-31 59h40" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
        <div style="z-index:1; display:flex; justify-content:space-between; align-items:center; gap:.75rem">
            <span style="display:grid; line-height:1rem; font-size:.75rem; color:var(--jds-muted)">Available soon <span>Get notified</span></span>
            <x-jds::button variant="secondary" class="jds-pressable-feedback">
                Notify me
                <x-jds::pressable-feedback.ripple />
            </x-jds::button>
        </div>
    </article>
    @foreach ([['Indie Hackers', '148 members', 'John', 'IH', 'warning'], ['AI Builders', '362 members', 'Martha', 'AI', 'accent']] as [$title, $members, $owner, $initials, $token])
        <x-jds::pressable-feedback style="display:grid; justify-items:start; align-content:start; min-block-size:10rem; min-inline-size:0; padding:1rem; border:0; border-radius:calc(var(--jds-radius) * 3); color:var(--jds-surface-foreground); background:var(--jds-surface); text-align:start; box-shadow:var(--jds-surface-shadow)">
            <x-jds::pressable-feedback.ripple :style="'--jds-pressable-feedback-ripple-color:var(--jds-'.$token.')'" />
            <span aria-hidden="true" style="display:grid; place-items:center; inline-size:3.5rem; block-size:3.5rem; border-radius:50%; color:var(--jds-muted); background:var(--jds-surface-secondary); font-weight:600">{{ $initials }}</span>
            <span style="display:grid; gap:.25rem; margin-block-start:.75rem; line-height:1rem">
                <strong style="font-size:.875rem">{{ $title }}</strong>
                <span style="color:var(--jds-muted); font-size:.75rem">{{ $members }}</span>
            </span>
            <span style="display:flex; align-items:center; gap:.5rem; margin-block-start:.5rem; font-size:.75rem; line-height:1rem; color:var(--jds-muted)">
                <span aria-hidden="true" style="inline-size:1rem; block-size:1rem; border-radius:50%; background:var(--jds-surface-tertiary)"></span>
                By {{ $owner }}
            </span>
        </x-jds::pressable-feedback>
    @endforeach
    @foreach ([['Bridging the Future', 'Today, 6:30 PM', 'M6 17h36M8 40V24h32v16M16 31h1m14 0h1M18 17V8h12v9'], ['Avocado Hackathon', 'Wed, 4:30 PM', 'M24 4C17 4 8 21 8 30a16 16 0 1 0 32 0C40 21 31 4 24 4Z M31 31a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z']] as [$title, $time, $path])
        <x-jds::pressable-feedback style="grid-column:1/-1; align-items:center; gap:.75rem; min-block-size:6rem; padding:.5rem; border:0; border-radius:calc(var(--jds-radius) * 3); color:var(--jds-foreground); background:transparent; text-align:start">
            <x-jds::pressable-feedback.highlight />
            <span aria-hidden="true" style="display:grid; place-items:center; flex:none; inline-size:5rem; block-size:5rem; border-radius:calc(var(--jds-radius) * 1.5); color:var(--jds-muted); background:var(--jds-surface-secondary)">
                <svg width="40" height="40" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}" /></svg>
            </span>
            <span style="display:grid; gap:.25rem; line-height:1rem">
                <strong style="font-size:.875rem">{{ $title }}</strong>
                <span style="font-size:.75rem; color:var(--jds-muted)">{{ $time }}</span>
            </span>
        </x-jds::pressable-feedback>
    @endforeach
</div>
