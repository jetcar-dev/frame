<style>
    .tag-empty { color: var(--jds-muted); padding: 4px; }
    .jds-tag-group:has([data-slot="tag"]) .tag-empty { display: none; }
</style>

<div style="display:flex; flex-direction:column; gap:32px; width:min(28rem,100%)">
    <x-jds::tag-group selection-mode="single" allows-removing style="max-width:24rem">
        <x-jds::label>Default Remove Button</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="remove-news">News</x-jds::tag>
            <x-jds::tag id="remove-travel">Travel</x-jds::tag>
            <x-jds::tag id="remove-gaming">Gaming</x-jds::tag>
            <x-jds::tag id="remove-shopping">Shopping</x-jds::tag>
            <span class="tag-empty" role="status">No categories found</span>
        </x-jds::tag-group.list>
        <x-jds::description>Click the X to remove tags</x-jds::description>
    </x-jds::tag-group>

    <x-jds::tag-group selection-mode="single" allows-removing>
        <x-jds::label>Custom Remove Button</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="custom-react" text-value="React">React
                <x-jds::tag.remove-button>
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14M6.53 5.47a.75.75 0 0 0-1.06 1.06L6.94 8 5.47 9.47a.75.75 0 1 0 1.06 1.06L8 9.06l1.47 1.47a.75.75 0 1 0 1.06-1.06L9.06 8l1.47-1.47a.75.75 0 1 0-1.06-1.06L8 6.94z"/></svg>
                </x-jds::tag.remove-button>
            </x-jds::tag>
            <x-jds::tag id="custom-vue" text-value="Vue">Vue
                <x-jds::tag.remove-button>
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14M6.53 5.47a.75.75 0 0 0-1.06 1.06L6.94 8 5.47 9.47a.75.75 0 1 0 1.06 1.06L8 9.06l1.47 1.47a.75.75 0 1 0 1.06-1.06L9.06 8l1.47-1.47a.75.75 0 1 0-1.06-1.06L8 6.94z"/></svg>
                </x-jds::tag.remove-button>
            </x-jds::tag>
            <x-jds::tag id="custom-angular" text-value="Angular">Angular
                <x-jds::tag.remove-button>
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14M6.53 5.47a.75.75 0 0 0-1.06 1.06L6.94 8 5.47 9.47a.75.75 0 1 0 1.06 1.06L8 9.06l1.47 1.47a.75.75 0 1 0 1.06-1.06L9.06 8l1.47-1.47a.75.75 0 1 0-1.06-1.06L8 6.94z"/></svg>
                </x-jds::tag.remove-button>
            </x-jds::tag>
            <x-jds::tag id="custom-svelte" text-value="Svelte">Svelte
                <x-jds::tag.remove-button>
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14M6.53 5.47a.75.75 0 0 0-1.06 1.06L6.94 8 5.47 9.47a.75.75 0 1 0 1.06 1.06L8 9.06l1.47 1.47a.75.75 0 1 0 1.06-1.06L9.06 8l1.47-1.47a.75.75 0 1 0-1.06-1.06L8 6.94z"/></svg>
                </x-jds::tag.remove-button>
            </x-jds::tag>
            <span class="tag-empty" role="status">No frameworks found</span>
        </x-jds::tag-group.list>
        <x-jds::description>Custom remove button with icon</x-jds::description>
    </x-jds::tag-group>
</div>
