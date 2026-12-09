<x-jds::close-button class="custom-close-button" />

<style>
    .custom-close-button {
        width: 2rem;
        height: 2rem;
        border-radius: 9999px;
    }

    @media (hover: hover) {
        .custom-close-button:hover { color: var(--jds-foreground); }
    }

    .custom-close-button:active,
    .custom-close-button[data-pressed="true"] { transform: scale(.95); }
</style>
