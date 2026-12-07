<x-jds::card style="width:100%;max-width:400px">
    <x-jds::card.header>
        <x-jds::card.title id="terms-title">Terms and Conditions</x-jds::card.title>
        <x-jds::card.description>Please review before proceeding</x-jds::card.description>
    </x-jds::card.header>
    <x-jds::card.content style="padding:0">
        <x-jds::scroll-shadow :size="80" style="height:300px;padding-inline:1rem;line-height:1.5"
            tabindex="0" role="region" aria-labelledby="terms-title">
            <div style="display:grid;gap:1rem">
                @for ($i = 0; $i < 10; $i++)
                    <p style="margin:0">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam pulvinar risus non
                        risus hendrerit venenatis. Pellentesque sit amet hendrerit risus, sed porttitor quam.
                        Morbi accumsan cursus enim, sed ultricies sapien.
                    </p>
                @endfor
            </div>
        </x-jds::scroll-shadow>
    </x-jds::card.content>
    <x-jds::card.footer style="margin-top:1rem;gap:0.5rem">
        <x-jds::button variant="secondary" style="width:100%">Cancel</x-jds::button>
        <x-jds::button style="width:100%">Accept</x-jds::button>
    </x-jds::card.footer>
</x-jds::card>
