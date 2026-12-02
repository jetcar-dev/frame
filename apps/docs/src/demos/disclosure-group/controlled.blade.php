<style>
    .native-preview { box-sizing: border-box; width: 100%; max-width: 28rem; text-align: center; }
    .native-preview p { margin: 0; }
    .native-preview-details { display: flex; flex-direction: column; align-items: center; padding: 1rem; color: var(--muted); font-size: .875rem; line-height: 1.25rem; }
    .native-preview-qr { display: block; width: 100%; max-width: 13.5rem; height: auto; aspect-ratio: 1; object-fit: cover; }
    .native-preview-action { margin-top: 1rem; text-decoration: none; }
    .native-preview { margin-inline: auto; padding: 1rem; }
    .native-preview-details { gap: .5rem; margin-inline: .5rem; }
    .native-preview-trigger { justify-content: space-between; }
    .native-preview-trigger[aria-expanded="false"] {
        --jds-button-bg: transparent;
        --jds-button-bg-hover: transparent;
        --jds-button-bg-pressed: transparent;
        --jds-button-fg: color-mix(in oklab, var(--foreground) 90%, transparent);
    }
    .native-preview-trigger span { display: inline-flex; align-items: center; gap: .5rem; }
    .native-preview .jds-disclosure__indicator { color: var(--muted); }
    .native-preview .jds-separator { margin-block: .5rem; }
    .native-preview header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
    .native-preview header h3 { margin: 0; font-size: 1.125rem; line-height: 1.75rem; font-weight: 600; }
    .native-preview header div { display: flex; gap: .5rem; }
</style>

<div class="native-preview">
    <header>
        <h3>HeroUI Native</h3>
        <div>
            <x-jds::button id="native-prev" size="sm" variant="secondary" is-icon-only is-disabled aria-label="이전 항목">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 10 4-4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </x-jds::button>
            <x-jds::button id="native-next" size="sm" variant="secondary" is-icon-only aria-label="다음 항목">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </x-jds::button>
        </div>
    </header>
    <x-jds::disclosure-group id="native-topics" :expanded-keys="['preview']" role="group" aria-label="HeroUI Native 안내">
        @foreach ([
            'preview' => ['HeroUI Native 미리보기', '카메라로 QR 코드를 스캔하면 HeroUI Native 컴포넌트를 미리 볼 수 있습니다.', '기기에 Expo Go가 설치되어 있어야 합니다.'],
            'download' => ['앱 다운로드', 'HeroUI Native 컴포넌트를 모바일 기기에서 확인하려면 Expo Go를 먼저 설치하세요.', 'iOS와 Android에서 사용할 수 있습니다.'],
        ] as $key => [$title, $description, $note])
            @unless ($loop->first)
                <x-jds::separator />
            @endunless
            <x-jds::disclosure :id="$key">
                <x-jds::disclosure.heading>
                    <x-jds::button slot="trigger" variant="secondary" full-width class="native-preview-trigger">
                        <span>
                            @if ($key === 'preview')
                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.25"><path d="M2 2h4v4H2zM10 2h4v4h-4zM2 10h4v4H2zM10 10h2v2h-2zM14 10v4h-2M8 2v2M2 8h2m2 0h2v3m2-3h4m-6 5v1"/></svg>
                            @else
                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"><rect x="4" y="1.5" width="8" height="13" rx="1.5"/><path d="M7 12h2"/></svg>
                            @endif
                            {{ $title }}
                        </span>
                        <x-jds::disclosure.indicator />
                    </x-jds::button>
                </x-jds::disclosure.heading>
                <x-jds::disclosure.content>
                    <x-jds::disclosure.body class="native-preview-details">
                        <p>{{ $description }}</p>
                        <img class="native-preview-qr" src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/images/qr-code-native.png" width="216" height="216" alt="Expo Go에서 HeroUI Native를 미리 보는 QR 코드" />
                        <p>{{ $note }}</p>
                        <a class="jds-button jds-button--md jds-button--primary native-preview-action" href="https://expo.dev/go" target="_blank" rel="noopener noreferrer">Expo Go 열기</a>
                    </x-jds::disclosure.body>
                </x-jds::disclosure.content>
            </x-jds::disclosure>
        @endforeach
    </x-jds::disclosure-group>
</div>

<script>
    (() => {
        const group = document.getElementById('native-topics');
        const previous = document.getElementById('native-prev');
        const next = document.getElementById('native-next');
        const ids = ['preview', 'download'];
        let index = 0;

        function show(expandedKeys) {
            group.dispatchEvent(new CustomEvent('jds:disclosure-group-set-expanded', {
                bubbles: true,
                detail: {expandedKeys},
            }));
            index = Math.max(0, ids.indexOf(expandedKeys[0]));
            previous.disabled = index === 0;
            next.disabled = index === ids.length - 1;
        }

        group.addEventListener('jds:disclosure-group-change', (event) => {
            if (event.target === group) show(event.detail.expandedKeys);
        });
        previous.addEventListener('click', () => show([ids[index - 1]]));
        next.addEventListener('click', () => show([ids[index + 1]]));
    })();
</script>
