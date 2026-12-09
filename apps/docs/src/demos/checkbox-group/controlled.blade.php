<div style="width: min(100%, 20rem);">
    <x-jds::checkbox-group id="skills" name="skills[]" :value="['coding', 'design']">
        <x-jds::label>Your skills</x-jds::label>
        <x-jds::checkbox value="coding">Coding</x-jds::checkbox>
        <x-jds::checkbox value="design">Design</x-jds::checkbox>
        <x-jds::checkbox value="writing">Writing</x-jds::checkbox>
    </x-jds::checkbox-group>

    <p id="selected-skills" style="margin: 1rem 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">
        Selected: coding, design
    </p>
</div>

<script>
    const skills = document.getElementById('skills');
    const selectedSkills = document.getElementById('selected-skills');

    skills.addEventListener('input', () => {
        selectedSkills.textContent = 'Selected: ' + (skills.value.join(', ') || 'None');
    });

    // Set a selection from JavaScript with skills.value = ['writing'].
</script>
