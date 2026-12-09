<div style="width: 100%; max-width: 28rem;">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: 1rem;">
        <p style="margin: 0; color: var(--jds-muted); font-size: .875rem;">펼친 항목: <strong id="open-section">소개</strong></p>
        <div style="display: flex; gap: .5rem;">
            <x-jds::button id="accordion-prev" size="sm" variant="secondary" is-icon-only is-disabled aria-label="이전 항목">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="m4 10 4-4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </x-jds::button>
            <x-jds::button id="accordion-next" size="sm" variant="secondary" is-icon-only aria-label="다음 항목">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </x-jds::button>
        </div>
    </div>
    <x-jds::accordion id="controlled-accordion" :expanded-keys="[0]">
        @foreach (['소개', '핵심 개념', '고급 사용법'] as $section)
            <x-jds::accordion.item :id="$loop->index" :trigger-id="'guide-trigger-'.$loop->index">
                <x-jds::accordion.heading>
                    <x-jds::accordion.trigger>{{ $section }}<x-jds::accordion.indicator /></x-jds::accordion.trigger>
                </x-jds::accordion.heading>
                <x-jds::accordion.panel>
                    <x-jds::accordion.body>{{ $section }}에서 필요한 내용을 확인합니다.</x-jds::accordion.body>
                </x-jds::accordion.panel>
            </x-jds::accordion.item>
        @endforeach
    </x-jds::accordion>
</div>

<script>
    (() => {
        const accordion = document.getElementById('controlled-accordion');
        const previous = document.getElementById('accordion-prev');
        const next = document.getElementById('accordion-next');
        const status = document.getElementById('open-section');
        const titles = ['소개', '핵심 개념', '고급 사용법'];
        let current = 0;

        function setExpanded(keys) {
            current = keys.length ? Number(keys[0]) : -1;
            accordion.dispatchEvent(new CustomEvent('jds:accordion-set-expanded', {
                bubbles: true, detail: {expandedKeys: keys},
            }));
            status.textContent = titles[current] ?? '없음';
            previous.disabled = current <= 0;
            next.disabled = current >= titles.length - 1;
        }

        accordion.addEventListener('jds:accordion-change', ({detail}) => setExpanded(detail.expandedKeys));
        previous.addEventListener('click', () => setExpanded([String(current - 1)]));
        next.addEventListener('click', () => setExpanded([String(current + 1)]));
    })();
</script>
