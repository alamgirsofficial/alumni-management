<!-- Personal info Section -->
<form id="personalForm" action="{{ route('profile.update.personal') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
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
                        <div class="profile-img-edit-container mb-3">
                            <img id="profile-img-preview" alt="Profile" name="profile_image" class="profile-img-edit rounded-4">
                            <div class="profile-overlay">
                                <i class="fas fa-camera fa-2x texts-white"></i>
                                <input type="file" class="d-none" id="profileImageUpload" name="profile_image" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="edit-full-name" name="profile[full_name]" value="{{ old('profile.full_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nick Name</label>
                        <input type="text" class="form-control" id="edit-nick-name" name="users[name]" value="{{ old('users.name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit-email" name="users[email]" value="{{ old('users.email') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" id="edit-phone" name="contacts[phone]" value="{{ old('contacts.phone') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Father's Name</label>
                        <input type="text" class="form-control" id="edit-father" name="profile[father_name]" value="{{ old('profile.father_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mother's Name</label>
                        <input type="text" class="form-control" id="edit-mother" name="profile[mother_name]" value="{{ old('profile.mother_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" id="edit-dob" name="profile[date_of_birth]" value="{{ old('profile.date_of_birth') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select" id="edit-gender" name="profile[gender]">
                            <option value="">Select One</option>
                            <option value="Male" {{ old('profile.gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('profile.gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('profile.gender') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Blood Group</label>
                        <select class="form-select" id="edit-blood" name="profile[blood_group]">
                            <option value="">Select One</option>
                            <option value="A+" {{ old('profile.blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                            <option value="A-" {{ old('profile.blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                            <option value="B+" {{ old('profile.blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                            <option value="B-" {{ old('profile.blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                            <option value="AB+" {{ old('profile.blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                            <option value="AB-" {{ old('profile.blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                            <option value="O+" {{ old('profile.blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ old('profile.blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Marital Status</label>
                        <select class="form-select" id="marital-status" name="profile[marital_status]">
                            <option value="">Select One</option>
                            <option value="Single" {{ old('profile.marital_status') == 'Single' ? 'selected' : '' }}>Single</option>
                            <option value="Married" {{ old('profile.marital_status') == 'Married' ? 'selected' : '' }}>Married</option>
                            <option value="Divorced" {{ old('profile.marital_status') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                            <option value="Widowed" {{ old('profile.marital_status') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" id="edit-address" name="contacts[address]" value="{{ old('contacts.address') }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Bio</label>
                        <textarea class="form-control" id="edit-bio" name="profile[bio]" rows="3">{{ old('profile.bio') }}</textarea>
                    </div>





                    <!-- Social Link edit section  -->
                    <div class="col-md-12 mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">
                                        <i class="fab fa-facebook-f"></i>
                                    </span>
                                    <input type="url" id="edit-facebook" name="contacts[facebook]" class="form-control" placeholder="Facebook Profile URL">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">
                                        <i class="fa-brands fa-square-linkedin"></i>
                                    </span>
                                    <input type="url" id="edit-linkedin" name="contacts[linkedin]" class="form-control" placeholder="LinkedIn Profile URL">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">
                                        <i class="fab fa-github"></i>
                                    </span>
                                    <input type="url" id="edit-github" name="contacts[github]" class="form-control" placeholder="Github Profile URL">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fab fa-instagram"></i>
                                    </span>
                                    <input type="url" id="edit-instagram" name="contacts[instagram]" class="form-control" placeholder="Instagram Profile URL">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Social Link edit section  end -->
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Save Personal Info
                </button>
            </div>
        </div>
    </div>
</form>





<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<!-- php flasher base code  -->
<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Profile image upload preview
        document.querySelector('.profile-overlay').addEventListener('click', function() {
            document.getElementById('profileImageUpload').click();
        });

        // Handle image preview
        document.getElementById('profileImageUpload').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('profile-img-preview').src = event.target.result;
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Load profile data on page load
        loadProfileData();

        function loadProfileData() {
            console.log("Loading profile data...");

            axios.get("{{ route('profile.data') }}")
                .then(response => {
                    console.log("Profile data loaded:", response.data);
                    const user = response.data;

                    if (user && typeof user === 'object') {
                        populateEditForm(user);
                    } else {
                        console.error("Invalid user data received:", user);
                    }
                })
                .catch(error => {
                    console.error("Error loading profile data:", error);
                    if (error.response) {
                        console.error("Response:", error.response.data);
                        console.error("Status:", error.response.status);
                    }
                });
        }


        // ############################ Insert Data from table to show edit form ########################### 



        function populateEditForm(user) {
            console.log("Populating form with user data:", user);

            try {
                // Basic user info
                setInputValue("edit-nick-name", user.name);
                setInputValue("edit-email", user.email);

                // Profile info
                if (user.profile) {
                    setInputValue("edit-full-name", user.profile.full_name);
                    setInputValue("edit-father", user.profile.father_name);
                    setInputValue("edit-mother", user.profile.mother_name);
                    setInputValue("edit-bio", user.profile.bio);
                    setInputValue("edit-dob", user.profile.date_of_birth);

                    // Select fields
                    setSelectValue("edit-gender", user.profile.gender);
                    setSelectValue("edit-blood", user.profile.blood_group);
                    setSelectValue("marital-status", user.profile.marital_status);

                    // Profile image
                    setProfileImage(user.profile.profile_image);
                }

                // Contact info
                if (user.contacts) {
                    setInputValue("edit-phone", user.contacts.phone);
                    setInputValue("edit-address", user.contacts.address);
                    setInputValue("edit-facebook", user.contacts.facebook);
                    setInputValue("edit-linkedin", user.contacts.linkedin);
                    setInputValue("edit-github", user.contacts.github);
                    setInputValue("edit-instagram", user.contacts.instagram);
                }
            } catch (error) {
                console.error("Error populating form:", error);
            }
        } 
        // Helper functions
        function setInputValue(elementId, value) {
            const element = document.getElementById(elementId);
            if (element) {
                element.value = value || "";
            } else {
                console.warn(`Element with ID '${elementId}' not found`);
            }
        }

        function setSelectValue(elementId, value) {
            const element = document.getElementById(elementId);
            if (element && value) {
                element.value = value;
            } else if (element) {
                element.value = "";
            }
        }

        function setProfileImage(imagePath) {
            const profileImg = document.getElementById("profile-img-preview");
            if (profileImg) {
                if (imagePath) {
                    profileImg.src = "/storage/profiles/" + imagePath;
                } else {
                    profileImg.src = "{{ asset('assets/images/profile/logo.jpeg') }}";
                }
            }
        }


        // Form submission handler
        document.getElementById('personalForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;

            // Debug: Log form data before submission
            const formData = new FormData(this);
            console.log("Form submission data:");
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }
        });
    });
</script> -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Profile image upload preview
        document.querySelector('.profile-overlay').addEventListener('click', function() {
            document.getElementById('profileImageUpload').click();
        });

        document.getElementById('profileImageUpload').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('profile-img-preview').src = event.target.result;
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Load profile data
        loadProfileData();

        function loadProfileData() {
            axios.get("{{ route('profile.data') }}")
                .then(response => {
                    populateEditForm(response.data);
                })
                .catch(error => {
                    errorToast("Failed to load profile data!");
                    console.error(error);
                });
        }

        function populateEditForm(user) {
            try {
                setInputValue("edit-nick-name", user.name);
                setInputValue("edit-email", user.email);

                if (user.profile) {
                    setInputValue("edit-full-name", user.profile.full_name);
                    setInputValue("edit-father", user.profile.father_name);
                    setInputValue("edit-mother", user.profile.mother_name);
                    setInputValue("edit-bio", user.profile.bio);
                    setInputValue("edit-dob", user.profile.date_of_birth);

                    setSelectValue("edit-gender", user.profile.gender);
                    setSelectValue("edit-blood", user.profile.blood_group);
                    setSelectValue("marital-status", user.profile.marital_status);

                    setProfileImage(user.profile.profile_image);
                }

                if (user.contacts) {
                    setInputValue("edit-phone", user.contacts.phone);
                    setInputValue("edit-address", user.contacts.address);
                    setInputValue("edit-facebook", user.contacts.facebook);
                    setInputValue("edit-linkedin", user.contacts.linkedin);
                    setInputValue("edit-github", user.contacts.github);
                    setInputValue("edit-instagram", user.contacts.instagram);
                }
            } catch (error) {
                console.error("Error populating form:", error);
            }
        }

        function setInputValue(id, value) {
            const el = document.getElementById(id);
            if (el) el.value = value || "";
        }

        function setSelectValue(id, value) {
            const el = document.getElementById(id);
            if (el) el.value = value || "";
        }

        function setProfileImage(imagePath) {
            const profileImg = document.getElementById("profile-img-preview");
            if (profileImg) {
                profileImg.src = imagePath ?
                    "/storage/profiles/" + imagePath :
                    "{{ asset('assets/images/profile/logo.jpeg') }}";
            }
        }

        // Form submission with Toastify notification
        document.getElementById('personalForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;

            let formData = new FormData(this);

            axios.post("{{ route('profile.update.personal') }}", formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(res => {
                    successToast(res.data.message || "Profile updated successfully!");
                    loadProfileData();
                })
                .catch(err => {
                    let errorMsg = "Something went wrong!";
                    if (err.response?.data?.errors) {
                        errorMsg = Object.values(err.response.data.errors).flat().join(', ');
                    } else if (err.response?.data?.message) {
                        errorMsg = err.response.data.message;
                    }
                errorToast(errorMsg);
                })
                .finally(() => {
                    submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes';
                    submitBtn.disabled = false;
                });
        });
    });
</script>