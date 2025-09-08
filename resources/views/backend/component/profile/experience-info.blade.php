<!-- Professional Section -->
<form id="professionalForm" action="{{ route('profile.update.professional') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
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
                <button type="submit" id="submitBtn"  class="btn btn-primary mt-3">
                    <i class="fas fa-save"></i>Save Professional Info</button>
            </div>
        </div>
    </div>
</form>



<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
   document.addEventListener("DOMContentLoaded", function() {
    let proIndex = 0;

    // Load profile data
    function loadProfileData() {
        axios.get("{{route('profile.data')}}")
            .then(res => {
                console.log("Profile Data:", res.data);
                populateProForm(res.data);
            })
            .catch(err => {
                console.error("Error loading profile:", err);
            });
    }

    // Populate Professional Form
    function populateProForm(user) {
        try {
            if (user.experiences && user.experiences.length > 0) {
                document.getElementById("proFields").innerHTML = "";
                user.experiences.forEach((exp, index) => {
                    addExperienceField(exp, index);
                });
                proIndex = user.experiences.length;
            } else {
                document.getElementById("proFields").innerHTML = "";
                addExperienceField({}, 0);
                proIndex = 1;
            }
        } catch (error) {
            console.error("Error populating form: ", error);
        }
    }

    // Add Field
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

    // Add more
    document.getElementById("addPro").addEventListener("click", function() {
        addExperienceField();
        proIndex++;
    });

    // Remove field
    document.body.addEventListener("click", function(e) {
        if (e.target.classList.contains("remove-pro")) {
            e.target.closest(".pro-item").remove();
        }
    });

    // Submit form
    document.getElementById("professionalForm").addEventListener("submit", function(e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        submitBtn.disabled = true;

        let formData = new FormData(this);
        formData.append('_method', 'PUT');

        axios.post("{{ route('profile.update.professional') }}", formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => {
                 successToast( res.data.message || "Experience info updated successfully!");
                loadProfileData();
            })
            .catch(err => {    
                let errorMessage = "Error saving experience info";
                if (err.response?.data?.errors) {
                    errorMessage = Object.values(err.response.data.errors).flat().join(', ');
                }else if (err.response?.data?.message) {
                    errorMessage = err.response.data.message;
                }
                errorToast(errorMessage);
                console.error("Error saving experience info:", err);
                
            })
            .finally(() => {
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Professional Info';
                submitBtn.disabled = false;
            });
    });

    // Initial load
    loadProfileData();
});

</script>