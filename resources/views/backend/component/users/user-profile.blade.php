
    <div class="container py-5">
        <div class="profile-card bg-white p-4">
            <div class="row m-3 p-2">
                <!-- Header Section -->
                <div class="col-md-12 bg-light rounded-3 p-4 mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <img id="profile-img" src="https://via.placeholder.com/120" alt="Profile" class="profile-img me-4">
                                <div>
                                    <h2 class="mb-1" id="user-name">Loading...</h2>
                                    <p class="text-muted mb-2" id="user-type">Member</p>
                                    <div class="social-icons">
                                        <a id="linkedin" target="_blank" href="#"><i class="fab fa-linkedin"></i></a>
                                        <a id="github" target="_blank" href="#"><i class="fab fa-github-square"></i></a>
                                        <a id="facebook" target="_blank" href="#"><i class="fab fa-facebook-square"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <ul class="list-unstyled">
                                <li class="d-flex mb-2"><strong>Phone:</strong> <span id="phone">Loading...</span></li>
                                <li class="d-flex mb-2"><strong>Email:</strong> <span id="email">Loading...</span></li>
                                <li class="d-flex mb-2"><strong>Batch:</strong> <span id="batch">Loading...</span></li>
                                <li class="d-flex mb-2"><strong>Member ID:</strong> <span id="member_id">Loading...</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Bio and Personal Info -->
                        <div class="profile-section">
                            <h4 class="fw-bold mb-3">Profile Bio</h4>
                            <p id="bio" class="text-muted">Loading bio information...</p>
                            <hr>
                            
                            <h5 class="fw-bold mb-3">Personal Information</h5>
                            <ul class="list-unstyled">
                                <li class="d-flex"><strong>Full Name:</strong> <span id="full-name">Loading...</span></li>
                                <li class="d-flex"><strong>Father's Name:</strong> <span id="father">Loading...</span></li>
                                <li class="d-flex"><strong>Mother's Name:</strong> <span id="mother">Loading...</span></li>
                                <li class="d-flex"><strong>Date of Birth:</strong> <span id="dob">Loading...</span></li>
                                <li class="d-flex"><strong>Gender:</strong> <span id="gender">Loading...</span></li>
                                <li class="d-flex"><strong>Religion:</strong> <span id="religion">Loading...</span></li>
                                <li class="d-flex"><strong>Blood Group:</strong> <span id="blood_group">Loading...</span></li>
                                <li class="d-flex"><strong>Marital Status:</strong> <span id="marital_status">Loading...</span></li>
                                <li class="d-flex"><strong>Address:</strong> <span id="address">Loading...</span></li>
                            </ul>
                        </div>
                        
                        <!-- Skills -->
                        <div class="profile-section">
                            <h5 class="fw-bold mb-3">Skills & Interests</h5>
                            <div id="intrest-list" class="d-flex flex-wrap">
                                <span class="skill-badge">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Education -->
                        <div class="profile-section">
                            <h5 class="fw-bold mb-3">Education</h5>
                            <div class="timeline">
                                <div id="education-list">
                                    <div class="timeline-item">
                                        <div class="timeline-date">Loading...</div>
                                        <h5>Loading...</h5>
                                        <p class="text-muted">Loading...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Experience -->
                        <div class="profile-section">
                            <h5 class="fw-bold mb-3">Professional Experience</h5>
                            <div class="timeline">
                                <div id="experience-list">
                                    <div class="timeline-item">
                                        <div class="timeline-date">Loading...</div>
                                        <h5>Loading...</h5>
                                        <p>Loading...</p>
                                        <h6>Loading...</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Simulating API call with mock data for demonstration
            // In your actual code, you would use:
            // axios.get("/profile/show")
            
            // Mock user data for demonstration
            const mockUserData = {
                name: "John Doe",
                email: "john.doe@example.com",
                profile: {
                    full_name: "John William Doe",
                    father_name: "William Doe",
                    mother_name: "Mary Doe",
                    bio: "Experienced full-stack developer with 5+ years of expertise in building scalable web applications. Passionate about clean code and user experience.",
                    date_of_birth: "1990-05-15",
                    gender: "Male",
                    religion: "Christian",
                    blood_group: "O+",
                    marital_status: "Married",
                    profile_image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=387&q=80"
                },
                contacts: {
                    phone: "+1 (555) 123-4567",
                    address: "123 Main St, New York, NY 10001",
                    linkedin: "https://linkedin.com/in/johndoe",
                    github: "https://github.com/johndoe",
                    facebook: "https://facebook.com/johndoe"
                },
                alumniinfo: {
                    batch: "2012",
                    member_id: "ALU123456"
                },
                interests: [
                    { interest_name: "Web Development" },
                    { interest_name: "Photography" },
                    { interest_name: "Hiking" },
                    { interest_name: "Reading" }
                ],
                educations: [
                    {
                        degree: "MSc in Computer Science",
                        institution: "Massachusetts Institute of Technology",
                        passing_year: "2014",
                        result: "3.8/4.0"
                    },
                    {
                        degree: "BSc in Software Engineering",
                        institution: "Stanford University",
                        passing_year: "2012",
                        result: "3.9/4.0"
                    }
                ],
                experiences: [
                    {
                        designation: "Senior Developer",
                        company: "Tech Solutions Inc.",
                        start_date: "2020-01",
                        end_date: null,
                        description: "Lead a team of developers in building enterprise applications."
                    },
                    {
                        designation: "Web Developer",
                        company: "Digital Creations LLC",
                        start_date: "2016-03",
                        end_date: "2019-12",
                        description: "Developed and maintained client websites and web applications."
                    }
                ]
            };

            // Function to process user data
            function processUserData(user) {
                // User Info
                document.getElementById("user-name").innerText = user.name;
                document.getElementById("email").innerText = user.email;

                // Profile Info
                document.getElementById("full-name").innerText = user.profile.full_name ?? "N/A";
                document.getElementById("father").innerText = user.profile?.father_name ?? "N/A";
                document.getElementById("mother").innerText = user.profile?.mother_name ?? "N/A";
                document.getElementById("bio").innerText = user.profile?.bio ?? "N/A";
                document.getElementById("dob").innerText = user.profile?.date_of_birth ?? "N/A";
                document.getElementById("gender").innerText = user.profile?.gender ?? "N/A";
                document.getElementById("religion").innerText = user.profile?.religion ?? "N/A";
                document.getElementById("blood_group").innerText = user.profile?.blood_group ?? "N/A";
                document.getElementById("marital_status").innerText = user.profile?.marital_status ?? "N/A";
                
                if (user.profile?.profile_image) {
                    document.getElementById("profile-img").src = user.profile.profile_image;
                }

                // Contact Social Links
                document.getElementById("phone").innerText = user.contacts?.phone ?? "N/A";
                document.getElementById("address").innerText = user.contacts?.address ?? "N/A";
                
                if (user.contacts?.linkedin) {
                    document.getElementById("linkedin").href = user.contacts.linkedin;
                }
                
                if (user.contacts?.github) {
                    document.getElementById("github").href = user.contacts.github;
                }
                
                if (user.contacts?.facebook) {
                    document.getElementById("facebook").href = user.contacts.facebook;
                }

                // Alumni info
                document.getElementById("batch").innerText = user.alumniinfo?.batch ?? "N/A";
                document.getElementById("member_id").innerText = user.alumniinfo?.member_id ?? "N/A";

                // Interests
                let interestHtml = "";
                if (user.interests && user.interests.length > 0) {
                    user.interests.forEach(e => {
                        interestHtml += `<span class="skill-badge">${e.interest_name}</span>`;
                    });
                } else {
                    interestHtml = "<span class='text-muted'>No interests listed</span>";
                }
                document.getElementById("intrest-list").innerHTML = interestHtml;

                // Education
                let eduHtml = "";
                if (user.educations && user.educations.length > 0) {
                    user.educations.forEach(e => {
                        eduHtml += `
                            <div class="timeline-item">
                                <div class="timeline-date">${e.passing_year}</div>
                                <h5>${e.degree}</h5>
                                <p class="text-muted">${e.institution} <span> | ${e.result}</span></p>
                            </div>`;
                    });
                } else {
                    eduHtml = "<div class='timeline-item'><p class='text-muted'>No education information available</p></div>";
                }
                document.getElementById("education-list").innerHTML = eduHtml;

                // Experiences
                let expHtml = "";
                if (user.experiences && user.experiences.length > 0) {
                    user.experiences.forEach(ex => {
                        const endDate = ex.end_date ?? 'Present';
                        expHtml += `
                            <div class="timeline-item">
                                <div class="timeline-date"><strong>Duration:</strong> ${ex.start_date} - ${endDate}</div>
                                <h5>${ex.designation}</h5>
                                <p>${ex.description}</p>
                                <h6>${ex.company}</h6>
                            </div>`;
                    });
                } else {
                    expHtml = "<div class='timeline-item'><p class='text-muted'>No experience information available</p></div>";
                }
                document.getElementById("experience-list").innerHTML = expHtml;
            }

            // For demonstration, we're using mock data
            // In your actual implementation, use:
            // axios.get("/profile/show")
            //     .then(res => {
            //         processUserData(res.data);
            //     })
            //     .catch(err => {
            //         console.error(err);
            //         alert("Error loading profile data");
            //     });
            
            // Using mock data for demonstration
            processUserData(mockUserData);
        });
    </script>
