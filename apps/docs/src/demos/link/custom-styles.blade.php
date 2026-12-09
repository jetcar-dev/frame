<x-jds::link href="#" class="subtle-link">
    Call to action
    <x-jds::link.icon />
</x-jds::link>

<style>
    .subtle-link {
        color: oklch(.371 .0 0);
        text-decoration-line: underline;
        text-decoration-color: oklch(.87 0 0 / .8);
    }
    .subtle-link:hover { color: oklch(.205 0 0); }
    .subtle-link:where(.dark *, [data-jds-theme="dark"] *) {
        color: oklch(.87 0 0);
        text-decoration-color: oklch(.439 0 0 / .8);
    }
    .subtle-link:where(.dark *, [data-jds-theme="dark"] *):hover { color: oklch(.97 0 0); }
</style>
