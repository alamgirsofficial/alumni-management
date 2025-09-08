
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="footer-logo">
                        
                        <img src="{{asset('assets/images/logo.png')}}" alt="প্রাক্তন শিক্ষার্থী পরিষদ লোগো">
                        <div class="footer-logo-text">
                            <h5>প্রাক্তন শিক্ষার্থী পরিষদ</h5>
                            <p>উপকূলীয় আদর্শ উচ্চ বিদ্যালয়</p>
                        </div>
                    </div>
                    <p class="footer-about">আমাদের স্কুলের প্রাক্তন শিক্ষার্থীদের জন্য একটি প্ল্যাটফর্ম। সংযোগ রাখুন, স্মৃতি রোমন্থন করুন এবং বর্তমান শিক্ষার্থীদের সহায়তা করুন।</p>
                    <div class="footer-social d-flex">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                    <h5 class="footer-title">প্রয়োজনীয় লিংক</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="index.html">হোম</a></li>
                        <li><a href="about.html">আমাদের সম্পর্কে</a></li>
                        <li><a href="events.html">ইভেন্টস</a></li>
                        <li><a href="gallery.html">গ্যালারি</a></li>
                        <li><a href="blog.html">ব্লগ</a></li>
                        <li><a href="contact.html">যোগাযোগ</a></li>
                    </ul>
                </div>
                

                
                <div class="col-lg-4 col-md-4">
                    <h5 class="footer-title">নিউজলেটার</h5>
                    <p>আমাদের ইভেন্ট ও আপডেট পেতে সাবস্ক্রাইব করুন</p>
                    <form class="footer-newsletter">
                        <input type="email" placeholder="আপনার ইমেইল ঠিকানা">
                        <button type="submit">
                            <i class="fas fa-paper-plane me-2"></i> সাবস্ক্রাইব
                        </button>
                    </form>
                </div>
            </div>
            
            
        </div>
        <div class="footer-bottom">
                <div class="row align-items-center m-1">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="copyright mb-0">© ২০২৩ প্রাক্তন শিক্ষার্থী পরিষদ উপকূলীয় আদর্শ উচ্চ বিদ্যালয় । সর্বস্বত্ব সংরক্ষিত।</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-bottom-links d-flex justify-content-center justify-content-md-end">
                            <a href="#">গোপনীয়তা নীতি</a>
                            <a href="#">শর্তাবলী</a>
                            <a href="#">সাইট ম্যাপ</a>
                        </div>
                    </div>
                </div>
            </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- jQuery -->
    <script src="{{asset('assets/js/jquery.min.js')}}"></script> 
    <!-- Bootstrap JS -->
    <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>

     <!-- font awesome js -->
    <script src="{{asset('assets/fontawesome/js/all.min.js')}}"></script>
      <!-- Glide JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.5.0/glide.min.js"></script>
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS animation
      AOS.init();

        window.addEventListener('scroll', () => {
            document.querySelector('.back-to-top').classList.toggle('active', window.scrollY > 300);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to top button
        window.addEventListener('scroll', function() {
            const backToTop = document.querySelector('.back-to-top');
            if (window.pageYOffset > 300) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        });

        // Counter animation
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        function animateCounters() {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Start counter when element is in viewport
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => {
            observer.observe(counter);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>