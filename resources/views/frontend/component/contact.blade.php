<!-- Contact Section -->

<section id="contact" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-up">
                <h2 class="fw-bold mb-4">যোগাযোগ করুন</h2>
                <form id="contactForm">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">আপনার নাম</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">ইমেইল</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="batch" class="form-label">ব্যাচ</label>
                        <input type="text" class="form-control" id="batch">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">বার্তা</label>
                        <textarea class="form-control" id="message" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">পাঠান</button>
                </form>
            </div>



            <div class="col-lg-6" data-aos="fade-up">
                <div class="contact-info">
                    <h3 class="fw-bold mb-4">আমাদের ঠিকানা</h3>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> উপকূলীয় আদর্শ উচ্চ বিদ্যালয় <br> গহিরা, দোভাষীর হাট, আনোয়ারা, চট্টগ্রাম।</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i> +৮৮০ ২-১২৩৪৫৬৭৮</p>
                    <p><i class="fas fa-envelope me-2 text-primary"></i> exstudentforum2013@gmail.com</p>

                    <h3 class="fw-bold mt-5 mb-3">সোশ্যাল মিডিয়া</h3>
                    <div>
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let formData = {
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            batch: document.getElementById('batch').value.trim(),
            message: document.getElementById('message').value.trim(),
        };
        axios.post('/contact/store', formData)
            .then(response => {
                if (response.data.status === 'success') {
                    successToast(response.data.message);
                    document.getElementById('contactForm').reset();
                } else {
                    errorToast(response.data.message);
                }
            })
            .catch(error => {
                errorToast("Something went wrong, Please try again later.")
            });
    });
</script>