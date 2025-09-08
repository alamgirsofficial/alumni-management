<!-- Interests Section -->
<form id="interestForm" action="{{ route('profile.update.interests') }}" method="POST">
    @csrf
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingInterests">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInterests">
                <strong> Interested</strong>
            </button>
        </h2>
        <div id="collapseInterests" class="accordion-collapse collapse">
            <div class="accordion-body">
                
                <!-- এখানে আগ্রহগুলো badge আকারে দেখাবে -->
                <div id="interestsContainer" class="mb-3 d-flex flex-wrap gap-2"></div>

                <!-- নতুন আগ্রহ যোগ করার ইনপুট -->
                <div class="input-group">
                    <input type="text" id="newInterestInput" class="form-control" placeholder="Insert new interest" />
                    <button type="button" id="addInterestBtn" class="btn btn-primary">+</button>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary mt-3">
                    <i class="fas fa-save"></i> সংরক্ষণ করুন
                </button>
            </div>
        </div>
    </div>
</form>

<style>
.interest-badge {
    background: #e9f2ff;
    color: #333;
    border-radius: 20px;
    padding: 6px 12px;
    display: inline-flex;
    align-items: center;
}
.interest-badge button {
    border: none;
    background: transparent;
    font-size: 14px;
    margin-left: 6px;
    cursor: pointer;
    color: red;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let interests = [];

    // ✅ লোড করার ফাংশন
    function loadProfileData() {
        axios.get("{{ route('profile.data') }}")
            .then(res => {
                interests = res.data.interests?.map(i => i.interest_name) || [];
                renderInterests();
            })
            .catch(err => console.error("Error loading profile data:", err));
    }

    // ✅ UI রেন্ডার ফাংশন
    function renderInterests() {
        const container = document.getElementById("interestsContainer");
        container.innerHTML = "";
        interests.forEach((interest, index) => {
            let badge = document.createElement("span");
            badge.className = "interest-badge";
            badge.innerHTML = `
                ${interest}
                <button type="button" onclick="removeInterest(${index})">&times;</button>
                <input type="hidden" name="interests[${index}][name]" value="${interest}">
            `;
            container.appendChild(badge);
        });
    }

    // ✅ Interest Remove
    window.removeInterest = function(index) {
        interests.splice(index, 1);
        renderInterests();
    };

    // ✅ Interest Add
    document.getElementById("addInterestBtn").addEventListener("click", function () {
        const input = document.getElementById("newInterestInput");
        const value = input.value.trim();
        if (value) {
            interests.push(value);
            renderInterests();
            input.value = "";
        }
    });

    // ✅ Submit Form
    document.getElementById("interestForm").addEventListener("submit", function(e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        submitBtn.disabled = true;

        let formData = new FormData(this);
        axios.post("{{ route('profile.update.interests') }}", formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => {
                successToast(res.data.message || "Interests updated!");
                loadProfileData();
            })
            .catch(err => {
                let errorMessage = "Error saving interests";
                if (err.response?.data?.errors) {
                    errorMessage = Object.values(err.response.data.errors).flat().join(', ');
                } else if (err.response?.data?.message) {
                    errorMessage = err.response.data.message;
                }
                errorToast(errorMessage);
            })
            .finally(() => {
                submitBtn.innerHTML = '<i class="fas fa-save"></i> সংরক্ষণ করুন';
                submitBtn.disabled = false;
            });
    });

    // 🔥 প্রথমে ডাটা লোড করো
    loadProfileData();
});
</script>
