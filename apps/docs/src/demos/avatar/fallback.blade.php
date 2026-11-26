<div style="display: flex; align-items: center; gap: 1rem;">
    <x-jds::avatar>
        <x-jds::avatar.fallback>JD</x-jds::avatar.fallback>
    </x-jds::avatar>
    <x-jds::avatar>
        <x-jds::avatar.fallback role="img" aria-label="프로필 사진 없음">
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                <circle cx="8" cy="5" r="2.5" />
                <path d="M3 13a5 5 0 0 1 10 0" />
            </svg>
        </x-jds::avatar.fallback>
    </x-jds::avatar>
    <x-jds::avatar>
        <x-jds::avatar.image src="/images/avatar/unavailable.webp" alt="Profile photo" />
        <x-jds::avatar.fallback :delay-ms="600">NA</x-jds::avatar.fallback>
    </x-jds::avatar>
    <x-jds::avatar>
        <x-jds::avatar.fallback style="background: linear-gradient(to bottom right, #f6339a, #ad46ff); color: white;">GB</x-jds::avatar.fallback>
    </x-jds::avatar>
</div>
