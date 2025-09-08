<link href="{{ asset('assets/css/blog.css') }}" rel="stylesheet">

<section class="py-5">
    <div class="container-fluid ">

        <div class="text-center mb-5">
            <h2 class="section-title animate__animated animate__fadeIn">ব্লগ পেস্ট</h2>
            <p class="section-subtitle animate__animated animate__fadeIn animate__delay-1s">
                আমাদের কার্যক্রম সম্পর্কে জানতে এবং সর্বশেষ আপডেট পেতে আমাদের ব্লগ পোষ্টগুলি পড়ুন।
            </p>
        </div>
        <div class="row">
            @foreach($blogs as $blog)


            <div class="col-md-4">
                <!-- Blog Post 1 -->
                <div class="blog-card">
                    <div class="blog-img">
                       <img src="{{ asset('storage/blog/' . $blog->image) }}" alt="{{ $blog->title }}" />
                    </div>
                    <div class="blog-content">
                        
                        <div class="blog-categories">
                            <span class="blog-category">শিক্ষা</span>
                            <span class="blog-category">ইতিহাস</span>
                        </div>
                        <h2 class="blog-title">{{ $blog->title }}</h2>
                        <div class="blog-meta">
                            <span><i class="far fa-calendar-alt"></i> {{ $blog->created_at->format('d F, Y') }}</span>
                            <span><i class="far fa-comments"></i> ১২টি মন্তব্য</span>
                        </div>
                        <p class="blog-excerpt">
                            {{ Str::limit(strip_tags($blog->description, 100)) }}
                        </p>
                        
                       <div class="blog-footer d-flex justify-content-between align-items-center  border-top">
                        <div class="blog-author">
                            @if($blog->user && $blog->user->profile && $blog->user->profile->profile_image)
                            <img src="{{ asset('storage/profiles/' . $blog->user->profile->profile_image) }}"
                                alt="{{ $blog->user->name }}">
                            @else
                            <img src="{{ asset('assets/images/alumni/profile.svg') }}" alt="Default User">
                            @endif
                            <span><strong> লেখক:</strong> {{ $blog->user->name }}</span>
                        </div>
                        <div class="blog-content">
                            <a href="{{ route('viewPost', $blog->id) }}" class="btn btn-outline-success">বিস্তারিত পড়ুন</a>
                        </div>

                    </div>
                    </div>
                    
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>