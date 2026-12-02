<style>
    .native-preview { box-sizing: border-box; width: 100%; max-width: 28rem; text-align: center; }
    .native-preview p { margin: 0; }
    .native-preview-details { display: flex; flex-direction: column; align-items: center; padding: 1rem; color: var(--muted); font-size: .875rem; line-height: 1.25rem; }
    .native-preview-qr { display: block; width: 100%; max-width: 13.5rem; height: auto; aspect-ratio: 1; object-fit: cover; }
    .native-preview-action { margin-top: 1rem; text-decoration: none; }
    .native-preview-details { border-radius: calc(var(--radius) * 3); background: var(--surface); box-shadow: var(--surface-shadow); }
</style>

<x-jds::disclosure id="native-preview" default-expanded class="native-preview" data-custom="foo">
    <x-jds::disclosure.heading>
        <x-jds::button slot="trigger" variant="secondary">
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.25"><path d="M2 2h4v4H2zM10 2h4v4h-4zM2 10h4v4H2zM10 10h2v2h-2zM14 10v4h-2M8 2v2M2 8h2m2 0h2v3m2-3h4m-6 5v1"/></svg>
            HeroUI Native 미리보기
            <x-jds::disclosure.indicator />
        </x-jds::button>
    </x-jds::disclosure.heading>
    <x-jds::disclosure.content data-custom="bar">
        <x-jds::disclosure.body class="native-preview-details">
            <p>카메라로 QR 코드를 스캔하면 HeroUI Native 컴포넌트를 미리 볼 수 있습니다.</p>
            <img class="native-preview-qr" src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/images/qr-code-native.png" width="216" height="216" alt="Expo Go에서 HeroUI Native를 미리 보는 QR 코드" />
            <p>기기에 Expo Go가 설치되어 있어야 합니다.</p>
            <a class="jds-button jds-button--md jds-button--primary native-preview-action" href="https://expo.dev/go" target="_blank" rel="noopener noreferrer">Expo Go 열기</a>
        </x-jds::disclosure.body>
    </x-jds::disclosure.content>
</x-jds::disclosure>
