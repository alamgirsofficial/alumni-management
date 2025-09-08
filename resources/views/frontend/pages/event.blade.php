@extends('frontend.include.master')
@section('title','Our Events')

@section('content') 
   <!-- @include('frontend.component.breadcrumb', [
        'items' => $breadcrumbs,
        'bg_image' => 'about-bg.jpg'
   ]) -->

   <div class="hero-header">
        <div class="container text-center text-white hero-content animate__animated animate__fadeIn">
            <h1 class="hero-title animate__animated animate__fadeInDown">আমাদের ইভেন্ট গুলোতে যোগ দিন</h1>
            <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-1s">প্রাক্তন শিক্ষার্থীদের সাথে মিলিত হোন, স্মৃতিচারণ করুন এবং নতুন সম্পর্ক গড়ে তুলুন</p>
        </div>
    </div>




        <!-- Upcoming Events -->
       @include('frontend.events.event')



        <!-- Past Events Gallery -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title animate__animated animate__fadeIn">গত ইভেন্টস</h2>
                <p class="section-subtitle animate__animated animate__fadeIn animate__delay-1s">আমাদের পূর্বের সফল আয়োজনসমূহ</p>
            </div>
            
            <div class="row g-3">
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeIn">
                    <div class="past-event-card">
                        <img src="assets/images/events/image.jpg" class="img-fluid rounded" alt="গত ইভেন্ট ১">
                        <div class="past-event-overlay">
                            <h5>৬০তম বার্ষিকী</h5>
                            <p>২০১৮</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeIn animate__delay-1s">
                    <div class="past-event-card">
                        <img src="assets/images/events/bird.jpg" class="img-fluid rounded" alt="গত ইভেন্ট ২">
                        <div class="past-event-overlay">
                            <h5>স্পোর্টস ডে</h5>
                            <p>২০১৯</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeIn animate__delay-2s">
                    <div class="past-event-card">
                        <img src="assets/images/events/image.jpg" class="img-fluid rounded" alt="গত ইভেন্ট ৩">
                        <div class="past-event-overlay">
                            <h5>শিক্ষা সেমিনার</h5>
                            <p>২০২০</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeIn animate__delay-3s">
                    <div class="past-event-card">
                        <img src="assets/images/events/bird.jpg" class="img-fluid rounded" alt="গত ইভেন্ট ৪">
                        <div class="past-event-overlay">
                            <h5>সাংস্কৃতিক সন্ধ্যা</h5>
                            <p>২০২২</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="gallery.html" class="btn btn-primary px-4 py-2 animate__animated animate__fadeIn">
                    <i class="fas fa-images me-2"></i> সম্পূর্ণ গ্যালারি দেখুন
                </a>
            </div>
        </div>
    </section>

   <!-- Testimonials -->
    <section class="testimonial-slider py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title animate__animated animate__fadeIn">প্রতিক্রিয়া</h2>
                <p class="section-subtitle animate__animated animate__fadeIn animate__delay-1s">প্রাক্তন শিক্ষার্থীদের মতামত</p>
            </div>
            
            <div class="glide">
                <div class="glide__track" data-glide-el="track">
                    <div class="glide__slides">
                        <!-- Testimonial 1 -->
                        <div class="glide__slide">
                            <div class="testimonial-card">
                                <p class="testimonial-text">প্রতি বছর এই সম্মেলনে অংশগ্রহণ আমার জন্য একটি আবেগের বিষয়। পুরনো বন্ধুদের সাথে দেখা, নতুনদের সাথে পরিচয় এবং স্কুলের স্মৃতিচারণ করা সত্যিই অনবদ্য অভিজ্ঞতা।</p>
                                <div class="testimonial-author">
                                    <img src="assets/images/alumni/profile.svg" alt="মোহাম্মদ রফিক">
                                    <div class="author-info">
                                        <h5>মোহাম্মদ রফিক</h5>
                                        <p>১৯৯৫ ব্যাচ</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Testimonial 2 -->
                        <div class="glide__slide">
                            <div class="testimonial-card">
                                <p class="testimonial-text">গত বছর প্রথমবারের মতো ক্রীড়া প্রতিযোগিতায় অংশ নিয়েছিলাম। আমাদের ব্যাচের সাথে আবারও দল গঠন করে খেলার অনুভূতি ছিল অসাধারণ। এই আয়োজনের জন্য প্রাক্তন পরিষদকে ধন্যবাদ।</p>
                                <div class="testimonial-author">
                                    <img src="assets/images/testimonials/2.jpg" alt="আনিকা তাবাসসুম">
                                    <div class="author-info">
                                        <h5>আনিকা তাবাসসুম</h5>
                                        <p>২০০৫ ব্যাচ</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Testimonial 3 -->
                        <div class="glide__slide">
                            <div class="testimonial-card">
                                <p class="testimonial-text">ক্যারিয়ার গাইডেন্স সেমিনারে বক্তা হিসেবে অংশগ্রহণ আমার জন্য সম্মানের ছিল। বর্তমান শিক্ষার্থীদের সাহায্য করতে পেরে আমি গর্বিত। এই ধরনের উদ্যোগ আমাদের স্কুলকে আলাদা করে তোলে।</p>
                                <div class="testimonial-author">
                                    <img src="assets/images/testimonials/3.jpg" alt="ড. সাইফুল ইসলাম">
                                    <div class="author-info">
                                        <h5>ড. সাইফুল ইসলাম</h5>
                                        <p>১৯৮৮ ব্যাচ</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="glide__arrows" data-glide-el="controls">
                    <button class="glide__arrow glide__arrow--left" data-glide-dir="<"><i class="fas fa-chevron-left"></i></button>
                    <button class="glide__arrow glide__arrow--right" data-glide-dir=">"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>
    

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2 class="cta-title animate__animated animate__fadeInDown">আপনার ব্যাচের জন্য ইভেন্ট আয়োজন করতে চান?</h2>
            <p class="cta-subtitle animate__animated animate__fadeIn animate__delay-1s">আমাদের সাথে যোগাযোগ করুন এবং আপনার পরিকল্পনা শেয়ার করুন। আমরা আপনাকে সার্বিক সহযোগিতা করব।</p>
           <a href="{{route('contact-page')}}">
             <button  class="cta-btn animate__animated animate__fadeInUp animate__delay-2s">
                <i class="fas fa-paper-plane me-2"></i> বার্তা পাঠান
            </button>
           </a>
        </div>
    </section>

@endsection
      <script>

        // Initialize testimonial slider
        new Glide('.glide', {
            type: 'carousel',
            perView: 1,
            gap: 30,
            autoplay: 5000,
            breakpoints: {
                768: {
                    perView: 1
                }
            }
        }).mount();



        
    </script>


