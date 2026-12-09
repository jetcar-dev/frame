<x-jds::modal>
    <x-jds::button variant="secondary">Modal 열기</x-jds::button>
    <x-jds::modal.backdrop>
        <x-jds::modal.container>
            <x-jds::modal.dialog style="max-width:360px">
                <x-jds::modal.close-trigger />
                <x-jds::modal.header>
                    <x-jds::modal.icon aria-hidden="true" style="background:var(--jds-default);color:var(--jds-foreground)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16c-2 2-2 5-2 5s3 0 5-2M12 8l-4 4 4 4 4-4c4-4 4-8 4-8s-4 0-8 4ZM9 11l-4 1-2 3 5 1m5-1-1 5 3-2 1-4"/><circle cx="15.5" cy="8.5" r="1"/></svg></x-jds::modal.icon>
                    <x-jds::modal.heading>Frame에 오신 것을 환영합니다</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>
                    <p>접근성을 갖춘 화면을 빠르게 구성할 수 있는 Laravel Blade UI 라이브러리입니다. 필요한 기능을 조합해 일관된 사용자 경험을 만들 수 있습니다.</p>
                </x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button slot="close" style="width:100%">계속</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
