@php
    $questions = [
        [
            'id' => 'flight', 'title' => 'Which flight works best?',
            'options' => [
                ['id' => 'nonstop', 'label' => '11:05 AM nonstop', 'description' => 'Lands Saturday 3:20 PM, $1,240'],
                ['id' => 'one-stop', 'label' => '8:40 AM one-stop', 'description' => 'Lands Saturday 6:55 PM, $860'],
                ['id' => 'red-eye', 'label' => '11:50 PM red-eye', 'description' => 'Lands Sunday 5:30 AM, $790'],
            ],
        ],
        [
            'id' => 'extras', 'title' => 'Anything to add?', 'selectionMode' => 'multiple', 'allowCustom' => true,
            'options' => [
                ['id' => 'bag', 'label' => 'Checked bag', 'description' => '23 kg, $75 each way'],
                ['id' => 'legroom', 'label' => 'Extra legroom', 'description' => 'Aisle seat in row 14, $120'],
                ['id' => 'pickup', 'label' => 'Airport pickup', 'description' => 'A driver waiting at arrivals, $95'],
            ],
        ],
    ];
@endphp

<div id="flight-chat" class="approval-flight">
    <p class="approval-flight__prompt">Book me a flight to Tokyo next Friday</p>
    <div class="approval-flight__response">
        <p>I found three flights. Two quick questions first.</p>
        <x-jds::approval-card id="flight-approval" :questions="$questions" dismissible auto-close hidden />
        <p id="flight-result" class="approval-flight__summary" role="status" hidden tabindex="-1"></p>
        <p id="flight-reply" role="status" hidden></p>
    </div>
</div>

<style>
    .approval-flight { width: min(100%, 400px); display: grid; gap: 16px; }
    .approval-flight__response { display: grid; gap: 12px; }
    .approval-flight p { margin: 0; font-size: .875rem; line-height: 1.25rem; }
    .approval-flight__prompt { font-weight: 500; }
    .approval-flight__summary { color: var(--jds-muted); }
</style>

<script type="module">
    const card = document.getElementById('flight-approval');
    const result = document.getElementById('flight-result');
    const reply = document.getElementById('flight-reply');
    const flightOptions = @json(array_column($questions[0]['options'], 'label', 'id'));
    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        setTimeout(() => { card.hidden = false; }, 800);
    });
    observer.observe(document.getElementById('flight-chat'));

    function showResult(summary, message) {
        result.textContent = summary;
        result.hidden = false;
        result.focus({ preventScroll: true });
        setTimeout(() => {
            reply.textContent = message;
            reply.hidden = false;
        }, 600);
    }
    card.onsubmit = ({ detail: { answers, skipped } }) => {
        const answered = Object.keys(answers).length;
        const flight = flightOptions[answers.flight?.selected[0]];
        const message = flight ? `Booking the ${flight} flight.` : "No flight picked, so I'll keep looking.";
        showResult(`Answered ${answered} of ${answered + skipped.length} questions`, message);
    };
    card.addEventListener('approval:dismiss', () => showResult('Dismissed', 'Stopped. Nothing was booked.'));
</script>
