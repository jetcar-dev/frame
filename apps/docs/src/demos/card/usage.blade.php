<x-jds::card style="width:min(100%, 400px)">
    <svg aria-label="Dollar sign icon" role="img" width="24" height="24" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10" />
        <path d="M12 6v12m3-9H11a1.5 1.5 0 1 0 0 3h2a1.5 1.5 0 1 1 0 3H9" />
    </svg>

    <x-jds::card.header>
        <x-jds::card.title>Become an Acme Creator!</x-jds::card.title>
        <x-jds::card.description>
            Visit the Acme Creator Hub to sign up today and start earning credits from your fans and followers.
        </x-jds::card.description>
    </x-jds::card.header>

    <x-jds::card.footer>
        <x-jds::link href="https://heroui.com" target="_blank" rel="noopener noreferrer"
                     aria-label="Go to Acme Creator Hub (opens in new tab)">
            Creator Hub <x-jds::link.icon />
        </x-jds::link>
    </x-jds::card.footer>
</x-jds::card>
