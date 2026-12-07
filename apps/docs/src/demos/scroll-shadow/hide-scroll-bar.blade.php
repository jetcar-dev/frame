<div style="width:100%;max-width:24rem">
    <x-jds::scroll-shadow hide-scroll-bar style="max-height:240px;padding:1rem;box-sizing:border-box;line-height:1.5"
        tabindex="0" role="region" aria-label="Scrollable text with hidden scrollbar">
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
</div>
