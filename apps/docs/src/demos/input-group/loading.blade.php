<x-jds::text-field name="status" style="width: min(100%, 17.5rem);" aria-label="Status" default-value="Sending...">
    <x-jds::input-group>
        <x-jds::input-group.input />
        <x-jds::input-group.suffix><span class="sending-indicator" role="status" aria-label="Sending"></span></x-jds::input-group.suffix>
    </x-jds::input-group>
</x-jds::text-field>

<style>
    .sending-indicator {
        box-sizing: border-box;
        width: 1rem;
        height: 1rem;
        border: 2px solid currentColor;
        border-inline-start-color: transparent;
        border-radius: 50%;
        color: var(--jds-accent);
        animation: sending-spin .75s linear infinite;
    }
    @keyframes sending-spin { to { transform: rotate(1turn); } }
    @media (prefers-reduced-motion: reduce) { .sending-indicator { animation: none; } }
</style>
