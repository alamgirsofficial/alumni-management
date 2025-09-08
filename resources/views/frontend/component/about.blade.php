<div class="hero-header text-center text-white d-flex align-items-center">
    <div class="container">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">আমাদের ইতিহাস</h1>
        <p class="lead animate__animated animate__fadeInUp mt-3">প্রাক্তন শিক্ষার্থীদের এই প্ল্যাটফর্মটি সম্পর্কে জানুন</p>
    </div>
</div>

<!-- About Content -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="event-content">
                <h2 class="section-title">{{$about->title ?? 'About Us'}}</h2>

                <div>
                    {!! $about->description ?? '' !!}
                </div>

            </div>
            <div class="event-content">
                <div class="mission">
                    <div>
                        <h2 class="section-title">আমাদের মিশন</h2>
                        <br>
                        {!! $about->mission ?? '' !!}
                    </div>
                </div>
            </div>
            <div class="event-content">
                <div class="vission">
                    <h2 class="section-title">আমাদের ভিশন</h2>
                    <br>
                    {!! $about->vision ?? '' !!}
                </div>
            </div>






        </div>

        <div class="col-lg-4">


            <!-- President Card -->
            <div class="card shadow-lg border-0 text-center mb-4 rounded-3" data-aos="fade-up">
                <div class="card-body">
                    <img src="{{asset('assets/images/profile/logo.jpeg')}}"
                        class="rounded-circle shadow mb-3" width="120" height="120" alt="President">
                    <h3 class="card-title mb-0">Mr. Abdul Jabbar</h3>
                    <h6 class="text-muted">সভাপতি</h6>
                    <p> <strong>Mobile: </strong> 01212345678</p>

                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="#" class="btn btn-outline-primary btn-sm"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-info btn-sm"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-danger btn-sm"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-outline-dark btn-sm"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Secretary Card -->
            <div class="card shadow-lg border-0 text-center mb-4 rounded-3" data-aos="fade-up">
                <div class="card-body">
                    <img src="{{asset('assets/images/profile/logo.jpeg')}}"
                        class="rounded-circle shadow mb-3" width="120" height="120" alt="Secretary">
                    <h3 class="card-title mb-0">Mr. Abdul Jabbar</h3>
                    <h6 class="text-muted">Secretary</h6>
                     <p> <strong>Mobile: </strong> 01212345678</p>

                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="#" class="btn btn-outline-primary btn-sm"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-info btn-sm"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-danger btn-sm"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-outline-dark btn-sm"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Our Executive Members  -->
            <div class="card shadow-lg border-0 text-center mb-4 rounded-3" data-aos="fade-up">

            <div class="card-title">
                    <h3 class="section-title mt-4">আমাদের নির্বাহী সদস্যবৃন্দ</h3>
            </div>
                <div class="card-body">
                    <table class="table table-responsive table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Degignation</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <tr>
                                <td>2</td>
                                <td>Mr. Abdul Jabbar</td>
                                <td>সাধারণ সম্পাদক</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Mr. Abdul Jabbar</td>
                                <td>সহ-সভাপতি</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Mr. Abdul Jabbar</td>
                                <td>সহ-সাধারণ সম্পাদক</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Mr. Abdul Jabbar</td>
                                <td>কোষাধ্যক্ষ</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>Mr. Abdul Jabbar</td>
                                <td>সদস্য</td>
                            </tr>

                        </tbody>


                    </table>
                   

                    
                </div>
            </div>
        </div>
    </div>
</div>