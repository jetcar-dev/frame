{{-- Icons from @gravity-ui/icons (MIT). See LICENSE in this directory. --}}
<div style="display: grid; gap: 1rem;">
    <x-jds::toggle-button id="like-button" :is-selected="false">
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true" class="heart-outline"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M1.633 2.796c.762-.837 1.85-1.297 3.127-1.297 1.164 0 2.407.55 3.24 1.626.828-1.075 2.066-1.626 3.24-1.626 1.274 0 2.36.458 3.124 1.293.756.828 1.136 1.962 1.136 3.22 0 2.166-1.113 3.909-2.522 5.264-1.405 1.352-3.17 2.383-4.633 3.14a.75.75 0 0 1-.693-.002c-1.463-.765-3.228-1.788-4.633-3.133C1.61 9.93.5 8.193.5 6.013c0-1.255.378-2.389 1.133-3.217m1.109 1.01C2.287 4.306 2 5.053 2 6.013c0 1.624.816 2.996 2.057 4.184 1.146 1.098 2.6 1.985 3.945 2.705 1.335-.71 2.79-1.604 3.937-2.707C13.182 8.998 14 7.62 14 6.013c0-.963-.288-1.71-.744-2.21C12.808 3.314 12.14 3 11.24 3c-.976 0-2.093.628-2.527 1.95a.75.75 0 0 1-1.426 0C6.854 3.63 5.725 3 4.76 3c-.903 0-1.57.315-2.018.807" /></svg>
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true" class="heart-filled"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.76 1.5c-1.278 0-2.365.459-3.127 1.296C.878 3.624.5 4.758.5 6.013c0 2.18 1.11 3.917 2.52 5.268 1.404 1.345 3.17 2.368 4.632 3.133a.75.75 0 0 0 .693.002c1.463-.757 3.228-1.788 4.633-3.14 1.41-1.355 2.522-3.098 2.522-5.263 0-1.26-.38-2.393-1.136-3.221-.763-.835-1.85-1.293-3.124-1.293-1.076 0-1.966.399-2.643 1.151A4.5 4.5 0 0 0 8 3.504a4.5 4.5 0 0 0-.597-.854C6.726 1.898 5.836 1.5 4.76 1.5" /></svg>
        <span id="like-label">Like</span>
    </x-jds::toggle-button>
    <p style="margin: 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">
        Status: <span id="like-status" style="font-weight: 500;">Not selected</span>
    </p>
</div>

<style>
    #like-button[aria-pressed="true"] .heart-outline,
    #like-button[aria-pressed="false"] .heart-filled {
        display: none;
    }
</style>

<script>
    const button = document.getElementById('like-button');
    const label = document.getElementById('like-label');
    const status = document.getElementById('like-status');

    button.addEventListener('change', (event) => {
        const {selected} = event.detail;
        button.isSelected = selected;
        label.textContent = selected ? 'Liked' : 'Like';
        status.textContent = selected ? 'Selected' : 'Not selected';
    });
</script>
