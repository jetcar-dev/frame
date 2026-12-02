<x-jds::popover>
    <x-jds::popover.trigger aria-label="User profile" style="display:flex; align-items:center; gap:8px; text-align:start">
        <x-jds::avatar size="sm">
            <x-jds::avatar.image src="https://img.heroui.chat/image/avatar?w=400&h=400&u=1" alt="Sarah Johnson" />
            <x-jds::avatar.fallback>SJ</x-jds::avatar.fallback>
        </x-jds::avatar>
        <span style="display:flex; flex-direction:column">
            <span style="font-size:14px; line-height:20px; font-weight:500">Sarah Johnson</span>
            <span style="font-size:12px; line-height:16px; color:var(--muted)">@sarahj</span>
        </span>
    </x-jds::popover.trigger>
    <x-jds::popover.content style="width:320px">
        <x-jds::popover.dialog>
            <div style="display:flex; align-items:center; justify-content:space-between">
                <div style="display:flex; align-items:center; gap:12px">
                    <x-jds::avatar size="md">
                        <x-jds::avatar.image src="https://img.heroui.chat/image/avatar?w=400&h=400&u=1" alt="Sarah Johnson" />
                        <x-jds::avatar.fallback>SJ</x-jds::avatar.fallback>
                    </x-jds::avatar>
                    <div>
                        <x-jds::popover.heading style="font-weight:600">Sarah Johnson</x-jds::popover.heading>
                        <p style="margin:0; font-size:14px; line-height:20px; color:var(--muted)">@sarahj</p>
                    </div>
                </div>
                <x-jds::button id="follow-profile" size="sm" aria-pressed="false">Follow</x-jds::button>
            </div>
            <p style="margin:12px 0 0; font-size:14px; line-height:20px; color:var(--muted)">
                Product designer and creative director. Building beautiful experiences that matter.
            </p>
            <div style="display:flex; gap:16px; margin-top:12px">
                <div><strong style="font-weight:600">892</strong><span style="margin-inline-start:4px; font-size:14px; color:var(--muted)">Following</span></div>
                <div><strong style="font-weight:600">12.5K</strong><span style="margin-inline-start:4px; font-size:14px; color:var(--muted)">Followers</span></div>
            </div>
        </x-jds::popover.dialog>
    </x-jds::popover.content>
</x-jds::popover>

<script>
    const follow = document.getElementById('follow-profile');
    follow.addEventListener('click', () => {
        const following = follow.getAttribute('aria-pressed') !== 'true';
        follow.setAttribute('aria-pressed', String(following));
        follow.classList.toggle('jds-button--primary', !following);
        follow.classList.toggle('jds-button--tertiary', following);
        follow.textContent = following ? 'Following' : 'Follow';
    });
</script>
