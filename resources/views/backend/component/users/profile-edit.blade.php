

<div class="tab-pane fade" id="profile-edit" role="tabpanel">
    <style>
        .accordion-button:not(.collapsed) {
            background-color: #e9ecef;
            color: #0d6efd;
            font-weight: 600;
        }
    </style>
    <h4 class="fw-bold mb-3">Edit Profile</h4>
    <form id="profileEditForm">
        <!-- Accordion for Education + Professional -->
        <div class="accordion" id="editAccordion">
            <!-- Personal info Section -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingInfo">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInfo">
                        <strong>Personal Info</strong>
                    </button>
                </h2>
                <div id="collapseInfo" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-12 m-2">
                                <img id="profile-img" alt="Profile" class="profile-img me-3" width="120" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="edit-full-name" name="profile[full_name]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nick Name</label>
                                <input type="text" class="form-control" id="edit-nick-name" name="profile[nick_name]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit-email" name="contacts[email]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" id="edit-phone" name="contacts[phone]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="edit-dob" name="profile[date_of_birth]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" id="edit-gender" name="profile[gender]">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" id="edit-address" name="profile[address]">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control" id="edit-bio" name="profile[bio]" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Father's Name</label>
                                <input type="text" class="form-control" id="edit-father" name="profile[father_name]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mother's Name</label>
                                <input type="text" class="form-control" id="edit-mother" name="profile[mother_name]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Group</label>
                                <input type="text" class="form-control" id="edit-blood" name="profile[blood_group]">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" class="form-control" name="profile_image">
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Education Section -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingEducation">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEducation">
                        <strong>Education Info</strong>
                    </button>
                </h2>
                <div id="collapseEducation" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <div id="educationFields"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-3" id="addEducation">+ Add More Education</button>
                    </div>
                </div>
            </div>

            <!-- Professional Section -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingPro">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePro">
                        <strong>Professional Info</strong>
                    </button>
                </h2>
                <div id="collapsePro" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <div id="proFields"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-3" id="addPro">+ Add More Experience</button>
                    </div>
                </div>
            </div>

            <!-- Skills Section -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingSkills">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSkills">
                        <strong>Skills</strong>
                    </button>
                </h2>
                <div id="collapseSkills" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <div id="skillsFields"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-3" id="addSkill">+ Add More Skill</button>
                    </div>
                </div>
            </div>

            <!-- Interests Section -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingInterests">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInterests">
                        <strong>Interests</strong>
                    </button>
                </h2>
                <div id="collapseInterests" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <div id="interestsFields"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-3" id="addInterest">+ Add More Interest</button>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <!-- Save Button -->
        <div class="text-end">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
    </form>
</div>


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Load profile data for view tab
        loadProfileData();

        // Set up event listeners for edit form
        setupEditForm();

        // Add education field button
        document.getElementById("addEducation").addEventListener("click", function() {
            const eduHtml = `
                    <div class="edu-item border p-3 rounded mb-3">
                        <div class="mb-2">
                            <label class="form-label">Degree</label>
                            <input type="text" class="form-control" name="educations[][degree]" placeholder="Enter Degree">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Institute</label>
                            <input type="text" class="form-control" name="educations[][institution]" placeholder="Enter Institute">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Passing Year</label>
                            <input type="text" class="form-control" name="educations[][passing_year]" placeholder="Enter Passing Year">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Result / Grade</label>
                            <input type="text" class="form-control" name="educations[][result]" placeholder="Enter Result">
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-edu">Remove</button>
                    </div>`;
            document.getElementById("educationFields").insertAdjacentHTML('beforeend', eduHtml);
        });

        // Add professional field button
        document.getElementById("addPro").addEventListener("click", function() {
            const proHtml = `
                    <div class="pro-item border p-3 rounded mb-3">
                        <div class="mb-2">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" name="experiences[][company]" placeholder="Enter Company">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Position</label>
                            <input type="text" class="form-control" name="experiences[][designation]" placeholder="Enter Position">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="experiences[][start_date]">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="experiences[][end_date]">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="experiences[][description]" rows="2"></textarea>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-pro">Remove</button>
                    </div>`;
            document.getElementById("proFields").insertAdjacentHTML('beforeend', proHtml);
        });

        // Add skill field button
        document.getElementById("addSkill").addEventListener("click", function() {
            const skillHtml = `
                    <div class="skill-item border p-3 rounded mb-3">
                        <div class="mb-2">
                            <label class="form-label">Skill Name</label>
                            <input type="text" class="form-control" name="skills[][skill_name]" placeholder="Enter Skill Name">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Level</label>
                            <select class="form-select" name="skills[][level]">
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                                <option value="Expert">Expert</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-skill">Remove</button>
                    </div>`;
            document.getElementById("skillsFields").insertAdjacentHTML('beforeend', skillHtml);
        });

        // Add interest field button
        document.getElementById("addInterest").addEventListener("click", function() {
            const interestHtml = `
                    <div class="interest-item border p-3 rounded mb-3">
                        <div class="mb-2">
                            <label class="form-label">Interest</label>
                            <input type="text" class="form-control" name="interests[][interest_name]" placeholder="Enter Interest">
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-interest">Remove</button>
                    </div>`;
            document.getElementById("interestsFields").insertAdjacentHTML('beforeend', interestHtml);
        });

        // Remove buttons event delegation
        document.body.addEventListener("click", function(e) {
            if (e.target.classList.contains("remove-edu")) {
                e.target.closest(".edu-item").remove();
            }
            if (e.target.classList.contains("remove-pro")) {
                e.target.closest(".pro-item").remove();
            }
            if (e.target.classList.contains("remove-skill")) {
                e.target.closest(".skill-item").remove();
            }
            if (e.target.classList.contains("remove-interest")) {
                e.target.closest(".interest-item").remove();
            }
        });

        // Form submission
        document.getElementById("profileEditForm").addEventListener("submit", function(e) {
            e.preventDefault();
            updateProfile();
        });
    });

    function loadProfileData() {
        axios.get("/profile/show")
            .then(res => {
                const user = res.data;
                populateEditForm(user);
            })
            .catch(err => console.error(err));
    }

    function populateEditForm(user) {
        // Personal info
        if (user.profile) {
            document.getElementById("edit-full-name").value = user.profile.full_name ?? "N/A";
            document.getElementById("edit-father").value = user.profile.father_name ?? "N/A";
            document.getElementById("edit-mother").value = user.profile.mother_name ?? "N/A";
            document.getElementById("edit-bio").value = user.profile.bio ?? "N/A";
            document.getElementById("edit-dob").value = user.profile.date_of_birth ?? "N/A";


            document.getElementById("edit-nick-name").value = user.name ?? "N/A";
            document.getElementById("edit-email").value = user.email ?? "N/A";
            document.getElementById("edit-gender").value = user.profile.gender ?? "Male";
            document.getElementById("edit-address").value = user.profile.address ?? "";
            document.getElementById("edit-blood").value = user.profile.blood_group ?? "";
        }

        if (user.contacts) {
            
            document.getElementById("edit-phone").value = user.contacts.phone ?? "";
        }

        // Education
        let eduContainer = document.getElementById("educationFields");
        eduContainer.innerHTML = "";
        if (user.educations?.length > 0) {
            user.educations.forEach(edu => {
                eduContainer.insertAdjacentHTML("beforeend", `
                        <div class="edu-item border p-3 rounded mb-3">
                            <div class="mb-2">
                                <label class="form-label">Degree</label>
                                <input type="text" class="form-control" name="educations[][degree]" value="${edu.degree}" placeholder="Enter Degree">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Institute</label>
                                <input type="text" class="form-control" name="educations[][institution]" value="${edu.institution}" placeholder="Enter Institute">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Passing Year</label>
                                <input type="text" class="form-control" name="educations[][passing_year]" value="${edu.passing_year}" placeholder="Enter Passing Year">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Result / Grade</label>
                                <input type="text" class="form-control" name="educations[][result]" value="${edu.result}" placeholder="Enter Result">
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-edu">Remove</button>
                        </div>
                    `);
            });
        } else {
            // Add one empty education field if none exists
            document.getElementById("addEducation").click();
        }

        // Experiences
        let proContainer = document.getElementById("proFields");
        proContainer.innerHTML = "";
        if (user.experiences?.length > 0) {
            user.experiences.forEach(exp => {
                proContainer.insertAdjacentHTML("beforeend", `
                        <div class="pro-item border p-3 rounded mb-3">
                            <div class="mb-2">
                                <label class="form-label">Company</label>
                                <input type="text" class="form-control" name="experiences[][company]" value="${exp.company}" placeholder="Enter Company">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Position</label>
                                <input type="text" class="form-control" name="experiences[][designation]" value="${exp.designation}" placeholder="Enter Position">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="experiences[][start_date]" value="${exp.start_date}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" name="experiences[][end_date]" value="${exp.end_date}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="experiences[][description]" rows="2">${exp.description}</textarea>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-pro">Remove</button>
                        </div>
                    `);
            });
        } else {
            // Add one empty experience field if none exists
            document.getElementById("addPro").click();
        }

        // Skills
        let skillsContainer = document.getElementById("skillsFields");
        skillsContainer.innerHTML = "";
        if (user.skills?.length > 0) {
            user.skills.forEach(skill => {
                skillsContainer.insertAdjacentHTML("beforeend", `
                        <div class="skill-item border p-3 rounded mb-3">
                            <div class="mb-2">
                                <label class="form-label">Skill Name</label>
                                <input type="text" class="form-control" name="skills[][skill_name]" value="${skill.skill_name}" placeholder="Enter Skill Name">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Level</label>
                                <select class="form-select" name="skills[][level]">
                                    <option value="Beginner" ${skill.level === 'Beginner' ? 'selected' : ''}>Beginner</option>
                                    <option value="Intermediate" ${skill.level === 'Intermediate' ? 'selected' : ''}>Intermediate</option>
                                    <option value="Advanced" ${skill.level === 'Advanced' ? 'selected' : ''}>Advanced</option>
                                    <option value="Expert" ${skill.level === 'Expert' ? 'selected' : ''}>Expert</option>
                                </select>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-skill">Remove</button>
                        </div>
                    `);
            });
        } else {
            // Add one empty skill field if none exists
            document.getElementById("addSkill").click();
        }

        // Interests
        let interestsContainer = document.getElementById("interestsFields");
        interestsContainer.innerHTML = "";
        if (user.interests?.length > 0) {
            user.interests.forEach(interest => {
                interestsContainer.insertAdjacentHTML("beforeend", `
                        <div class="interest-item border p-3 rounded mb-3">
                            <div class="mb-2">
                                <label class="form-label">Interest</label>
                                <input type="text" class="form-control" name="interests[][interest_name]" value="${interest.interest_name}" placeholder="Enter Interest">
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-interest">Remove</button>
                        </div>
                    `);
            });
        } else {
            // Add one empty interest field if none exists
            document.getElementById("addInterest").click();
        }
    }

    function setupEditForm() {
        // Switch to edit tab when page loads if there's an error
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('edit') === 'true') {
            const editTab = new bootstrap.Tab(document.getElementById('profile-edit-tab'));
            editTab.show();
        }
    }

    function updateProfile() {
        const form = document.getElementById('profileEditForm');
        const formData = new FormData(form);

        axios.post('/profile/update', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(res => {
                alert('Profile updated successfully!');
                // Refresh the profile data
                loadProfileData();
                // Switch to view tab
                const viewTab = new bootstrap.Tab(document.getElementById('profile-tab'));
                viewTab.show();
            })
            .catch(err => {
                console.error(err);
                alert('Error updating profile. Please try again.');
            });
    }
</script>


