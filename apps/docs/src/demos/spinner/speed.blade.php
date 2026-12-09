<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1.25rem 2rem;">
    <div style="display: flex; flex-direction: column; align-items: center; gap: .5rem;">
        <x-jds::spinner style="--jds-spinner-duration: 1.5s;" aria-hidden="true" />
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">Slow</span>
    </div>
    <div style="display: flex; flex-direction: column; align-items: center; gap: .5rem;">
        <x-jds::spinner aria-hidden="true" />
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">Default</span>
    </div>
    <div style="display: flex; flex-direction: column; align-items: center; gap: .5rem;">
        <x-jds::spinner style="--jds-spinner-duration: 400ms;" aria-hidden="true" />
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">Fast</span>
    </div>
</div>
