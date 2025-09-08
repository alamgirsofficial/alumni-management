@extends('frontend.include.master')
@section('title','অ্যালামনাই ফোরাম ব্লগ')



@section('content')


<!-- Blog Header -->
<div class="blog-header">
    <div class="container">
        <h1>অ্যালামনাই ফোরাম ব্লগ</h1>
        <p>প্রাক্তন শিক্ষার্থীদের সাফল্য, অভিজ্ঞতা এবং স্কুলের স্মৃতিচারণমূলক লেখা পড়ুন এবং আপনার অভিজ্ঞতা শেয়ার করুন</p>
    </div>
</div>

<!-- Blog Content -->
<div class="container blog-container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            @foreach($blogs as $blog)
            <div class="blog-card">
                <div class="blog-img">

                    <img src="{{ asset('storage/blog/' . $blog->image) }}" alt="{{ $blog->title }}" />
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i>
                            {{ $blog->created_at->format('d F, Y') }}
                        </span>
                        <span><i class="far fa-user"></i> {{ $blog->user_name }}</span>
                    </div>
                    <h2 class="blog-title">{{ $blog->title }}</h2>
                    <p class="blog-excerpt">
                        {{ Str::limit(strip_tags($blog->description), 200) }}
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
            @endforeach

            <!-- Pagination -->
            {{ $blogs->links() }}
        </div>


        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Search Widget -->
            <div class="sidebar">
                <h3 class="sidebar-title">খুঁজুন</h3>
                <div class="search-form">
                    <input type="text" class="search-input" placeholder="ব্লগ খুঁজুন...">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <!-- Categories Widget -->
            <div class="sidebar">
                <h3 class="sidebar-title">বিষয়শ্রেণী</h3>
                <ul class="category-list">
                    <li> <a href="#"> শিক্ষা <span>১২</span></a> </li>
                    <li> <a href="#"> স্মৃতিচারণ <span>২৪</span></a> </li>
                    <li> <a href="#"> ক্যারিয়ার <span>১৮</span></a> </li>
                    <li> <a href="#"> ইভেন্ট <span>১৫</span></a> </li>
                    <li> <a href="#"> বৃত্তি <span>৮</span></a> </li>
                    <li> <a href="#"> স্কুলের সংবাদ <span>১২</span></a> </li>
                    <li> <a href="#"> প্রাক্তন শিক্ষার্থীদের সাফল্য <span>১৪</span></a> </li>
                </ul>
            </div>

            <!-- Recent Posts Widget -->
            <div class="sidebar">
                <h3 class="sidebar-title">সাম্প্রতিক পোস্ট</h3>
                @foreach($recentPosts as $recent)
                <div class="recent-post">
                    <div class="recent-post-img">
                        <img src="{{ asset('storage/blog/' . $recent->image) }}" alt="{{ $recent->title }}" />
                    </div>
                    <div class="recent-post-content">
                        <h4>{{ $recent->title }}</h4>
                        <p><i class="far fa-calendar-alt me-1"></i> {{ $recent->created_at->format('d F, Y') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
        </div>
    </div>
</div>

@endsection