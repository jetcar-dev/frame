@php
    $questions = [
        [
            'id' => 'method', 'title' => 'How should users sign in?',
            'options' => [
                ['id' => 'passkeys', 'label' => 'Passkeys', 'description' => 'Face ID or Touch ID, no passwords'],
                ['id' => 'magic-link', 'label' => 'Magic link', 'description' => 'A one-time link sent to their inbox'],
                ['id' => 'oauth', 'label' => 'Google or GitHub', 'description' => 'One click with an account they have'],
            ],
        ],
        [
            'id' => 'pages', 'title' => 'Which pages need sign-in?', 'selectionMode' => 'multiple',
            'options' => [
                ['id' => 'dashboard', 'label' => 'Dashboard', 'description' => 'Projects, usage, and billing'],
                ['id' => 'settings', 'label' => 'Settings', 'description' => 'Profile, team members, and API keys'],
                ['id' => 'admin', 'label' => 'Admin', 'description' => 'Feature flags and support tools'],
            ],
        ],
        [
            'id' => 'sessions', 'title' => 'Where do sessions live?', 'allowCustom' => true,
            'options' => [
                ['id' => 'database', 'label' => 'Database', 'description' => 'Sign out any device instantly'],
                ['id' => 'cookie', 'label' => 'Signed cookie', 'description' => 'Nothing to store or look up'],
                ['id' => 'redis', 'label' => 'Redis', 'description' => 'Fast reads that expire on their own'],
            ],
        ],
    ];
@endphp

<div style="width: min(100%, 400px); display: grid; gap: 12px;">
    <x-jds::approval-card id="sign-in-approval" :questions="$questions" dismissible auto-close />
    <p id="sign-in-result" role="status" style="margin: 0; font-size: .875rem; color: var(--jds-muted); text-align: center;" hidden tabindex="-1"></p>
</div>

<script type="module">
    const card = document.getElementById('sign-in-approval');
    const result = document.getElementById('sign-in-result');
    function showResult(text) {
        result.textContent = text;
        result.hidden = false;
        result.focus({ preventScroll: true });
    }
    card.onsubmit = ({ detail: { answers, skipped } }) => {
        const count = Object.keys(answers).length;
        showResult(`Sent ${count} ${count === 1 ? 'answer' : 'answers'}, ${skipped.length} skipped.`);
    };
    card.addEventListener('approval:dismiss', () => showResult('Dismissed. The agent stops here.'));
</script>
