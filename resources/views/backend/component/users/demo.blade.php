<script>
    // Inside your loadProfileData() function, after populating the personal info:
function populateEditForm(user) {
    console.log("Populating form with user data:", user);
    
    try {
        // ... your existing personal info code ...
        
        // Education info
        if (user.educations && user.educations.length > 0) {
            document.getElementById("educationFields").innerHTML = "";
            user.educations.forEach((edu, index) => {
                addEducationField(edu, index);
            });
            eduIndex = user.educations.length;
        }
        
        // Professional experiences
        if (user.experiences && user.experiences.length > 0) {
            document.getElementById("proFields").innerHTML = "";
            user.experiences.forEach((exp, index) => {
                addExperienceField(exp, index);
            });
            proIndex = user.experiences.length;
        }
        
        // Skills
        if (user.skills && user.skills.length > 0) {
            document.getElementById("skillsFields").innerHTML = "";
            user.skills.forEach((skill, index) => {
                addSkillField(skill, index);
            });
            skillIndex = user.skills.length;
        }
        
        // Interests
        if (user.interests && user.interests.length > 0) {
            document.getElementById("interestsFields").innerHTML = "";
            user.interests.forEach((interest, index) => {
                addInterestField(interest, index);
            });
            interestIndex = user.interests.length;
        }
        
    } catch (error) {
        console.error("Error populating form:", error);
    }
}

// Helper functions to add fields with data
function addEducationField(edu = {}, index = eduIndex) {
    const eduHtml = `
        <div class="edu-item border p-3 rounded mb-3">
            <div class="mb-2">
                <label class="form-label">Degree</label>
                <input type="text" class="form-control" name="educations[${index}][degree]" 
                    value="${edu.degree || ''}" placeholder="Enter Degree">
            </div>
            <div class="mb-2">
                <label class="form-label">Institute</label>
                <input type="text" class="form-control" name="educations[${index}][institution]" 
                    value="${edu.institution || ''}" placeholder="Enter Institute">
            </div>
            <div class="mb-2">
                <label class="form-label">Passing Year</label>
                <input type="text" class="form-control" name="educations[${index}][passing_year]" 
                    value="${edu.passing_year || ''}" placeholder="Enter Passing Year">
            </div>
            <div class="mb-2">
                <label class="form-label">Result / Grade</label>
                <input type="text" class="form-control" name="educations[${index}][result]" 
                    value="${edu.result || ''}" placeholder="Enter Result">
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-edu">Remove</button>
        </div>`;
    document.getElementById("educationFields").insertAdjacentHTML('beforeend', eduHtml);
}

function addExperienceField(exp = {}, index = proIndex) {
    const proHtml = `
        <div class="pro-item border p-3 rounded mb-3">
            <div class="mb-2">
                <label class="form-label">Company</label>
                <input type="text" class="form-control" name="experiences[${index}][company]" 
                    value="${exp.company || ''}" placeholder="Enter Company">
            </div>
            <div class="mb-2">
                <label class="form-label">Position</label>
                <input type="text" class="form-control" name="experiences[${index}][designation]" 
                    value="${exp.designation || ''}" placeholder="Enter Position">
            </div>
            <div class="mb-2">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="experiences[${index}][start_date]" 
                    value="${exp.start_date || ''}">
            </div>
            <div class="mb-2">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="experiences[${index}][end_date]" 
                    value="${exp.end_date || ''}">
            </div>
            <div class="mb-2">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="experiences[${index}][description]" 
                    rows="2">${exp.description || ''}</textarea>
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-pro">Remove</button>
        </div>`;
    document.getElementById("proFields").insertAdjacentHTML('beforeend', proHtml);
}

function addSkillField(skill = {}, index = skillIndex) {
    const skillHtml = `
        <div class="skill-item border p-3 rounded mb-3">
            <div class="mb-2">
                <label class="form-label">Skill Name</label>
                <input type="text" class="form-control" name="skills[${index}][skill_name]" 
                    value="${skill.skill_name || ''}" placeholder="Enter Skill Name">
            </div>
            <div class="mb-2">
                <label class="form-label">Level</label>
                <select class="form-select" name="skills[${index}][level]">
                    <option value="Beginner" ${skill.level === 'Beginner' ? 'selected' : ''}>Beginner</option>
                    <option value="Intermediate" ${skill.level === 'Intermediate' ? 'selected' : ''}>Intermediate</option>
                    <option value="Advanced" ${skill.level === 'Advanced' ? 'selected' : ''}>Advanced</option>
                    <option value="Expert" ${skill.level === 'Expert' ? 'selected' : ''}>Expert</option>
                </select>
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-skill">Remove</button>
        </div>`;
    document.getElementById("skillsFields").insertAdjacentHTML('beforeend', skillHtml);
}

function addInterestField(interest = {}, index = interestIndex) {
    const interestHtml = `
        <div class="interest-item border p-3 rounded mb-3">
            <div class="mb-2">
                <label class="form-label">Interest</label>
                <input type="text" class="form-control" name="interests[${index}][interest_name]" 
                    value="${interest.interest_name || ''}" placeholder="Enter Interest">
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-interest">Remove</button>
        </div>`;
    document.getElementById("interestsFields").insertAdjacentHTML('beforeend', interestHtml);
}

// Initialize indexes
let eduIndex = 0;
let proIndex = 0;
let skillIndex = 0;
let interestIndex = 0;

// Add event listeners for adding new fields
document.getElementById("addEducation").addEventListener("click", function() {
    addEducationField();
    eduIndex++;
});

document.getElementById("addPro").addEventListener("click", function() {
    addExperienceField();
    proIndex++;
});

document.getElementById("addSkill").addEventListener("click", function() {
    addSkillField();
    skillIndex++;
});

document.getElementById("addInterest").addEventListener("click", function() {
    addInterestField();
    interestIndex++;
});
</script>