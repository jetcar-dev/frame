@php
    $questions = [['id' => 'book', 'title' => 'Book Casa Lago']];
@endphp

<div class="approval-booking">
    <x-jds::approval-card id="booking-approval" :questions="$questions" skip-variant="tertiary" auto-close escape-skips
        :labels="['skip' => 'Decline', 'send' => 'Book']" aria-describedby="booking-location booking-total">
        <x-slot:media>
            <img class="approval-booking__photo" src="https://nextuipro.nyc3.cdn.digitaloceanspaces.com/components-images/places/7.jpg" width="56" height="56" alt="">
        </x-slot:media>
        <x-slot:subtitle>
            <p id="booking-location" class="approval-booking__location">
                <span>Bellagio, Lake Como</span><span aria-hidden="true">·</span>
                <span class="approval-booking__rating">
                    <svg width="14" height="14" viewBox="0 0 16 16" aria-hidden="true" fill="currentColor"><path d="M8 1.2 10 5.4l4.6.7-3.3 3.2.8 4.6L8 11.7l-4.1 2.2.8-4.6-3.3-3.2L6 5.4z" /></svg>
                    4.9
                </span>
            </p>
        </x-slot:subtitle>
        <div class="approval-booking__details">
            <dl class="approval-booking__dates">
                <div><dt>Check-in</dt><dd>Fri, Dec 20</dd></div>
                <div><dt>Check-out</dt><dd>Mon, Dec 23</dd></div>
                <div><dt>Guests</dt><dd>2 adults</dd></div>
                <div><dt>Room</dt><dd>Deluxe king</dd></div>
            </dl>
            <div class="approval-booking__summary">
                <dl class="approval-booking__prices">
                    <div><dt>$289 × 3 nights</dt><dd>$867.00</dd></div>
                    <div><dt>Taxes and fees</dt><dd>$112.71</dd></div>
                    <div id="booking-total"><dt>Total</dt><dd>$979.71</dd></div>
                </dl>
                <x-jds::chip color="success" size="sm" variant="soft">Free cancellation until Dec 18</x-jds::chip>
            </div>
        </div>
        <x-slot:footerStart>
            <x-jds::checkbox variant="secondary" name="always-allow">
                <x-slot:content>
                    <x-jds::checkbox.control><x-jds::checkbox.indicator /></x-jds::checkbox.control>
                    <x-jds::label element-type="span">Always allow under $1,000</x-jds::label>
                </x-slot:content>
            </x-jds::checkbox>
        </x-slot:footerStart>
        <x-slot:skipShortcut><x-jds::kbd><x-jds::kbd.abbr key-value="escape" /></x-jds::kbd></x-slot:skipShortcut>
        <x-slot:continueShortcut><x-jds::kbd><x-jds::kbd.abbr key-value="command" /><x-jds::kbd.abbr key-value="enter" /></x-jds::kbd></x-slot:continueShortcut>
    </x-jds::approval-card>
    <p id="booking-result" role="status" hidden tabindex="-1"></p>
</div>

<style>
    .approval-booking { width: min(100%, 480px); container-type: inline-size; }
    .approval-booking .jds-approval-card__header { align-items: center; }
    .approval-booking .jds-approval-card__heading { display: grid; gap: 4px; }
    .approval-booking__photo { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; outline: 1px solid color-mix(in oklab, var(--jds-foreground) 10%, transparent); outline-offset: -1px; }
    .approval-booking__location { display: flex; align-items: center; flex-wrap: wrap; column-gap: 6px; margin: 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem; }
    .approval-booking__rating { display: inline-flex; align-items: center; gap: 4px; }
    .approval-booking dt { color: var(--jds-muted); }
    .approval-booking__details { display: grid; gap: 24px; padding: 16px 8px 12px; font-size: .875rem; line-height: 1.25rem; }
    .approval-booking dl, .approval-booking dd { margin: 0; }
    .approval-booking__dates { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 16px; }
    .approval-booking__dates dt { margin-block-end: 4px; font-size: .75rem; line-height: 1rem; }
    @container (min-width: 24rem) {
        .approval-booking__dates { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    .approval-booking__summary { display: grid; gap: 12px; }
    .approval-booking__prices { display: grid; gap: 8px; }
    .approval-booking__prices div { display: flex; justify-content: space-between; gap: 16px; }
    .approval-booking__prices dd { font-variant-numeric: tabular-nums; }
    .approval-booking__prices div:last-child { font-weight: 500; }
    .approval-booking__prices div:last-child dt { color: inherit; }
    .approval-booking .jds-approval-card__actions > .jds-button { --jds-button-height: 32px; min-block-size: 32px; }
    .approval-booking .jds-checkbox__content { column-gap: 8px; }
    .approval-booking .jds-label { font-size: .75rem; line-height: 1rem; color: var(--jds-muted); font-weight: 400; }
    .approval-booking .jds-approval-card__shortcut .jds-kbd {
        min-inline-size: 20px; block-size: 20px; padding-inline: 4px; font-size: .75rem; line-height: 1;
        color: inherit; border-radius: calc(var(--jds-radius) * 3 - 6px);
        background: color-mix(in oklab, currentColor 10%, transparent);
        box-shadow: inset 0 0 0 1px color-mix(in oklab, currentColor 6%, transparent);
    }
    .approval-booking .jds-kbd__abbr { color: color-mix(in oklab, currentColor 70%, transparent); }
    .approval-booking .jds-approval-card__continue .jds-kbd { background: color-mix(in oklab, currentColor 16%, transparent); }
    @media (pointer: fine) {
        .approval-booking .jds-approval-card__actions > .jds-button { padding-inline-end: 6px; }
    }
    #booking-result { margin: 0; color: var(--jds-muted); font-size: .875rem; text-align: center; }
</style>

<script type="module">
    const card = document.getElementById('booking-approval');
    const result = document.getElementById('booking-result');
    card.querySelector('[data-approval-action="skip"]').setAttribute('aria-keyshortcuts', 'Escape');
    card.querySelector('[data-approval-action="continue"]').setAttribute('aria-keyshortcuts', 'Meta+Enter Control+Enter');
    card.onsubmit = ({ detail: { answers } }) => {
        const alwaysAllow = card.querySelector('input[name="always-allow"]').checked;
        result.textContent = Object.hasOwn(answers, 'book')
            ? alwaysAllow ? "Booked Casa Lago. Bookings under $1,000 won't ask again." : 'Booked Casa Lago.'
            : 'Declined. Nothing was booked.';
        result.hidden = false;
        result.focus({ preventScroll: true });
    };
</script>
