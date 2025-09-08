<!-- Skills Section -->
<form id="skillForm" action="{{ route('profile.update.skills') }}" method="POST">
    @csrf
    @method('PUT')
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingSkills">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSkills">
                <strong>Skills</strong>
            </button>
        </h2>
        <div id="collapseSkills" class="accordion-collapse collapse">
            <div class="accordion-body">
                <div id="skillsFields" class="mb-3 d-flex flex-column gap-2">
                    <!-- Existing skills will be loaded here dynamically -->
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addSkill">+ Add More Skill</button>
                <button type="submit" class="btn btn-primary mt-3">
                    <i class="fas fa-save"></i> Save Skills
                </button>
            </div>
        </div>
    </div>
</form>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const skillsFields = document.getElementById('skillsFields');
    const addSkillBtn = document.getElementById('addSkill');

    // Load existing skills (if any)
    const userSkills = @json(Auth::user()->skills ?? []);
    userSkills.forEach(skill => addSkillRow(skill.skill_name, skill.level));

    // Function to add a skill row
    function addSkillRow(name = '', level = '') {
        const row = document.createElement('div');
        row.classList.add('d-flex', 'gap-2', 'align-items-center');

        row.innerHTML = `
            <input type="text" name="skills[][name]" class="form-control" placeholder="Skill Name" value="${name}" required>
            <select name="skills[][level]" class="form-select" required>
                <option value="">Select Level</option>
                <option value="Beginner" ${level==='Beginner'?'selected':''}>Beginner</option>
                <option value="Intermediate" ${level==='Intermediate'?'selected':''}>Intermediate</option>
                <option value="Advanced" ${level==='Advanced'?'selected':''}>Advanced</option>
            </select>
            <button type="button" class="btn btn-danger btn-sm removeSkill">&times;</button>
        `;
        skillsFields.appendChild(row);

        // Remove skill row
        row.querySelector('.removeSkill').addEventListener('click', () => {
            row.remove();
        });
    }

    // Add new skill on button click
    addSkillBtn.addEventListener('click', () => addSkillRow());

    // Axios form submission
    const skillForm = document.getElementById('skillForm');
    skillForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(skillForm);

        axios.post(skillForm.action, formData)
            .then(res => {
                if(res.data.status === 'success') {
                    alert(res.data.message); // অথবা toast notification
                } else {
                    alert('Error: ' + res.data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Something went wrong!');
            });
    });
});
</script>








