@php
    $entries = [
        'Reviewed quarterly goals with the design team.',
        'Shipped dark mode tokens to production.',
        'Merged accessibility fixes for form fields.',
        'Published updated component documentation.',
        'Scheduled performance audit for next sprint.',
        'Added scroll shadow demos to the docs site.',
    ];
@endphp

<div style="width:100%;max-width:24rem">
    <x-jds::scroll-shadow hide-scroll-bar :size="48" variant="fade" class="activity-feed"
        tabindex="0" role="region" aria-label="Recent activity">
        <div style="display:grid;gap:.75rem">
            @foreach ($entries as $entry)
                <p style="margin:0">{{ $entry }}</p>
            @endforeach
        </div>
    </x-jds::scroll-shadow>
</div>

<style>
    .activity-feed {
        box-sizing: border-box;
        max-height: 12rem;
        padding: 1rem;
        border-radius: .75rem;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        background: linear-gradient(to bottom, rgb(250 250 250 / 90%), #fff);
        box-shadow: 0 0 0 1px rgb(0 0 0 / 5%);
        color: #525252;
        font-size: .875rem;
        line-height: 1.625;
    }

    [data-jds-theme="dark"] .activity-feed {
        background: linear-gradient(to bottom, rgb(23 23 23 / 80%), #171717);
        box-shadow: 0 0 0 1px rgb(255 255 255 / 10%);
        color: #a3a3a3;
    }
</style>
