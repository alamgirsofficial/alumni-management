@extends('backend.layout.app')
@section('title', 'User Profile')

<link rel="stylesheet" href="{{asset('assets/css/profile.css')}}" />

@section('content')


<div class="container-fluid py-2">
    <div class="profile-card bg-white p-4">
        <div class="d-flex justify-content-between bg-secondary-subtle rounded p-2 mb-3">
            <h4 class="fw-bold ">Profile</h4>
            <a type="button" href="{{route('profile.edit')}}" class="btn btn-outline-primary"><i class="fas fa-edit"></i> Edit Profile</a>
        </div>
        <!-- Profile View -->
        <div class="row rounded justify-content-between ">
            <!-- Left Column -->
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-4">
                    <div class="profile-img-edit-container mb-3">
                        <img id="profile-img" alt="Profile" class="profile-img-edit me-3 rounded-4 border border-dark-subtle" width="120">
                    </div>
                    <div class="mx-3">
                        <h4 class="mb-0" id="user-name"></h4>
                        <small class="text-muted">Full Stack Developer</small>
                        <div class="social-icons mb-3 mt-3">
                            <a id="linkedin" target="_blank" href="#"><i class="fa-brands fa-square-linkedin"></i></a>
                            <a id="github" target="_blank" href="#"><i class="fa-brands fa-square-github"></i></a>
                            <a id="facebook" target="_blank" href="#"><i class="fa-brands fa-square-facebook"></i></a>
                            <a id="instagram" target="_blank" href="#"><i class="fa-brands fa-square-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <ul class="list-unstyled mt-3">
                    <li class="d-flex mb-2"><strong>Phone :</strong> <span id="phone"></span></li>
                    <li class="d-flex mb-2"><strong>Email :</strong> <span id="email"></span></li>
                    <li class="d-flex mb-2"><strong>Batch :</strong> <span id="batch"></span></li>
                    <li class="d-flex mb-2"><strong>Member Id :</strong> <span id="member_id"></span></li>

                </ul>
            </div>

        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="bg-light p-3 m-2 rounded">
                    <h4 class="fw-bold">Profile Bio:</h4>
                    <p id="bio"></p>
                    <hr />
                    <ul class="list-unstyled mt-3">
                        <li class="d-flex mb-2"><strong style="width:180px">Full Name :</strong> <span id="full-name"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">Father Name :</strong> <span id="father"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">Mother Name :</strong> <span id="mother"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">Date of Birth :</strong> <span id="dob"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">gender :</strong> <span id="gender"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">Blood Group :</strong> <span id="blood_group"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">marital_status :</strong> <span id="marital_status"></span></li>
                        <li class="d-flex mb-2"><strong style="width:180px">Address :</strong> <span id="address"></span></li>
                    </ul>
                </div>
                <!-- Skills info show  -->
                <h5 class="fw-bold mb-3 mt-4">Interest Info</h5>
                <div class="profile-section">
                    <div id="intrest-list">

                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <div class="bg-light m-2 p-3 rounded">
                    <!-- Education -->
                    <h5 class="fw-bold mb-3">Educational Info</h5>
                    <div class="profile-section">
                        <div class="timeline">
                            <div id="education-list"></div>
                        </div>
                    </div>


                    <!-- Professional -->
                    <h5 class="fw-bold mb-3 mt-4">Professional Info</h5>
                    <div class="profile-section">
                        <div class="timeline">
                            <div id="experience-list"></div>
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
        axios.get("/profile/show")
            .then(res => {
                let user = res.data;

                // User Info
                document.getElementById("user-name").innerText = user?.name ?? "N/A";
                document.getElementById("email").innerText = user?.email;

                // Profile Info
                document.getElementById("full-name").innerText = user.profile?.full_name ?? "N/A";
                document.getElementById("father").innerText = user.profile?.father_name ?? "Insert Father name";
                document.getElementById("mother").innerText = user.profile?.mother_name ?? "Insert Mother name";
                document.getElementById("bio").innerText = user.profile?.bio ?? "Write Yourself Here";
                document.getElementById("dob").innerText = user.profile?.date_of_birth ?? "Update Field";
                document.getElementById("gender").innerText = user.profile?.gender ?? "Update Field";
                document.getElementById("blood_group").innerText = user.profile?.blood_group ?? "Insert Blood group";
                document.getElementById("marital_status").innerText = user.profile?.marital_status ?? "Update this field";

                const profileImg = document.getElementById("profile-img");
                profileImg.src = user.profile?.profile_image ?
                    "/storage/profiles/" + user.profile.profile_image :
                    "{{ asset('assets/images/profile/logo.jpeg') }}";

                // Contacts
                document.getElementById("phone").innerText = user.contacts?.phone ?? " Update Your Cell";
                document.getElementById("address").innerText = user.contacts?.address ?? "Update Your Address";
                document.getElementById("linkedin").href = user.contacts?.linkedin ?? "#";
                document.getElementById("github").href = user.contacts?.github ?? "#";
                document.getElementById("facebook").href = user.contacts?.facebook ?? "#";
                document.getElementById("instagram").href = user.contacts?.instagram ?? "#";

                // Alumni Info
                document.getElementById("batch").innerText = user.alumniinfo?.batch ?? "N/A";
                document.getElementById("member_id").innerText = user.alumniinfo?.member_id ?? "N/A";

                // Interests
                let interest = "";
                (user.interests ?? []).forEach(e => {
                    interest += `<span class="skill-badge">${e.interest_name}</span>`;
                });
                document.getElementById("intrest-list").innerHTML = interest;

                // Education
                let eduHtml = "";
                (user.educations ?? []).forEach(e => {
                    eduHtml += `
                <div class="timeline-item">
                    <div class="timeline-date"> Passing Year: ${e.passing_year}</div>
                    <h5>${e.degree}</h5>
                    <p class="text-muted">${e.institution} <span> | ${e.result}</span></p>
                </div>`;
                });
                document.getElementById("education-list").innerHTML = eduHtml;

                // Experiences
                let expHtml = "";
                (user.experiences ?? []).forEach(ex => {
                    expHtml += `
                <div class="timeline-item">
                    <div class="timeline-date"><strong>Duration:</strong> ${ex.start_date} - ${ex.end_date ?? 'Present'}</div>
                    <h5>${ex.designation}</h5>
                    <p>${ex.description}</p>
                    <h6>${ex.company}</h6>
                </div>`;
                });
                document.getElementById("experience-list").innerHTML = expHtml;
            })
            .catch(err => console.error(err));
    });
</script>


@endsection