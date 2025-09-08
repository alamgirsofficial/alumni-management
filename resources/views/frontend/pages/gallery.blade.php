@extends('frontend.include.master')
@section('title','Gallery apps')



@section('content') 

   @include('frontend.component.breadcrumb', [
    'items' => $breadcrumbs,
    'bg_image' => 'about-bg.jpg'
])



    





<!-- Gallery Section  1-->
<section id="gallery" class="py-3">
    <div class="container">
        <div class="text-left mb-5">
            <h2 class="fw-bold section-title">কৃতি সমবর্ধনা অনুষ্ঠান-২০২৫</h2>
        </div>
        <div class="row g-3">
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/1.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/1.jpg" alt="Gallery 1" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/2.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/2.jpg" alt="Gallery 2" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/1.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/1.jpg" alt="Gallery 3" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/2.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/2.jpg" alt="Gallery 4" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/1.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/1.jpg" alt="Gallery 5" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/2.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/2.jpg" alt="Gallery 6" class="img-fluid rounded gallery-img">
                </a>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn btn-outline-primary">আরো ছবি দেখুন</a>
        </div>
    </div>
</section>

<!-- Gallery Section  2-->
<section id="gallery" class="py-5">
    <div class="container">
        <div class="text-left mb-5">
            <h2 class="fw-bold section-title">বনভোজনের গ্যালারী</h2>
        </div>
        <div class="row g-3">
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/1.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/1.jpg" alt="Gallery 1" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/2.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/2.jpg" alt="Gallery 2" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/1.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/1.jpg" alt="Gallery 3" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/2.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/2.jpg" alt="Gallery 4" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/1.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/1.jpg" alt="Gallery 5" class="img-fluid rounded gallery-img">
                </a>
            </div>
            <div class="col-md-4 col-6">
                <a href="assets/images/gallery/2.jpg" data-lightbox="gallery">
                    <img src="assets/images/gallery/2.jpg" alt="Gallery 6" class="img-fluid rounded gallery-img">
                </a>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn btn-outline-primary">আরো ছবি দেখুন</a>
        </div>
    </div>
</section>

@endsection