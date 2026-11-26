<div class="textarea-rows-example">
    <div class="jds-textfield">
        <x-jds::label for="textarea-feedback">Short feedback</x-jds::label>
        <x-jds::textarea id="textarea-feedback" rows="3" placeholder="This week's highlights..." />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="textarea-notes">Detailed notes</x-jds::label>
        <x-jds::textarea id="textarea-notes" rows="6" style="resize: vertical;" placeholder="Write out the full meeting notes..." />
    </div>
</div>

<style>
    .textarea-rows-example { display: grid; gap: 1rem; width: min(100%, 24rem); }
    .textarea-rows-example > div { display: grid; gap: .5rem; }
</style>
