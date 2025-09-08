<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href=" {{route('home')}}">
            <img src="{{asset('assets/images/logo.png')}}" alt="পরিষদ লোগো">
            প্রাক্তন ছাত্র পরিষদ
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href=" {{route('home')}}">হোম</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('about-page')}}">আমাদের সম্পর্কে</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('event-page')}}">ইভেন্টস</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('gallery')}}">গ্যালারি</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('blog-page')}}">ব্লগ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('contact-page')}}">যোগাযোগ</a>
                </li>
            </ul>


            @if (Route::has('login'))

            @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-login ms-lg-3"> Dashboard </a>
            @else
            <a href="{{ route('login') }}" class="btn btn-login ms-lg-3"> <i class="fas fa-sign-in-alt me-2"></i> লগ ইন </a>
            @endauth
            @endif
        </div>
    </div>
</nav>