 <!-- Education Section -->
 <form id="educationForm" action="{{ route('profile.update.education') }}" method="POST" enctype="multipart/form-data">
     @csrf
     @method('PUT')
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
                 <button type="submit" id="submitBtn" class="btn btn-primary mt-3">
                     <i class="fas fa-save"></i> Save Education Info</button>
             </div>
         </div>
     </div>
 </form>

 <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    // ================= Toastify Functions =================
 
    document.addEventListener("DOMContentLoaded", function() {
        let eduIndex = 0;

        // ================= Load Profile Data =================
        function loadProfileData() {
            axios.get("{{ route('profile.data') }}")
                .then(res => {
                    populateEducationForm(res.data);
                })
                .catch(err => {
                    console.error("Error loading profile:", err);
                });
        }

        // ================= Populate Education Form =================
        function populateEducationForm(user) {
            const container = document.getElementById("educationFields");
            container.innerHTML = "";
            if (user.educations && user.educations.length > 0) {
                user.educations.forEach((edu, index) => {
                    addEducationField(edu, index);
                });
                eduIndex = user.educations.length;
            } else {
                addEducationField({}, 0);
                eduIndex = 1;
            }
        }

        function addEducationField(edu = {}, index = eduIndex) {
            const container = document.getElementById("educationFields");
            const html = `
            <div class="edu-item border p-3 rounded mb-3">
                <div class="mb-2">
                    <label class="form-label">Degree</label>
                    <input type="text" class="form-control" name="educations[${index}][degree]" value="${edu.degree || ''}" placeholder="Enter Degree">
                </div>
                <div class="mb-2">
                    <label class="form-label">Institute</label>
                    <input type="text" class="form-control" name="educations[${index}][institution]" value="${edu.institution || ''}" placeholder="Enter Institute">
                </div>
                <div class="mb-2">
                    <label class="form-label">Passing Year</label>
                    <input type="text" class="form-control" name="educations[${index}][passing_year]" value="${edu.passing_year || ''}" placeholder="Enter Passing Year">
                </div>
                <div class="mb-2">
                    <label class="form-label">Result / Grade</label>
                    <input type="text" class="form-control" name="educations[${index}][result]" value="${edu.result || ''}" placeholder="Enter Result">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-edu">Remove</button>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
        }

        // ================= Add / Remove Buttons =================
        document.getElementById("addEducation").addEventListener("click", function() {
            addEducationField({}, eduIndex);
            eduIndex++;
        });

        document.body.addEventListener("click", function(e) {
            if (e.target.classList.contains("remove-edu")) {
                e.target.closest(".edu-item").remove();
            }
        });

        // ================= Form Submit with Toastify =================
        document.getElementById("educationForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;

            let formData = new FormData(this);
            formData.append('_method', 'PUT');

            axios.post("{{ route('profile.update.education') }}", formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => {
                successToast(res.data.message || 'Education info updated successfully!');
                loadProfileData(); // Refresh data after update
            })
            .catch(err => {
                let errorMessage = "Error occurred!";
                if (err.response?.data?.errors) {
                    errorMessage = Object.values(err.response.data.errors).flat().join(', ');
                } else if (err.response?.data?.message) {
                    errorMessage = err.response.data.message;
                }
                errorToast(errorMessage);
            })
            .finally(() => {
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Education Info';
                submitBtn.disabled = false;
            });
        });

        // ================= Initial Load =================
        loadProfileData();
    });
</script>
