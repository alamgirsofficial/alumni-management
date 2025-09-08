
 @extends('frontend.include.master')

@section('title', $blog->title . ' | অ্যালামনাই ফোরাম ব্লগ')

<link href="{{ asset('assets/css/blog.css') }}" rel="stylesheet">

@section('content')
<div class="blog-header">
    <div class="container">
        <h1>{{ $blog->title }}</h1>        
    </div>
</div>

<div class="container blog-container">
    <div class="row">
        <!-- Main Blog Content -->
        <div class="col-lg-8">
            <div class="blog-card">
                <div class="blog-img">
                
                    <img src="{{ asset('storage/blog/' . $blog->image) }}" alt="{{ $blog->title }}">

                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> {{ $blog->created_at->format('d F, Y') }}</span>
                        <span><i class="far fa-user"></i> {{ $blog->user_name }}</span>
                    </div>
                    <div class="blog-description">
                        {!! $blog->description !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Recent Posts -->
            <div class="sidebar">
                <h3 class="sidebar-title">সাম্প্রতিক পোস্ট</h3>
                @foreach($recentPosts as $recent)
                    <div class="recent-post">
                        <div class="recent-post-img">
                           
                            <img src="{{ asset('storage/blog/' . $recent->image) }}" alt="{{ $recent->title }}">
                        </div>
                        <div class="recent-post-content">
                            <h4>
                                <a href="{{ route('viewPost', $recent->id) }}">
                                    {{ $recent->title }}
                                </a>
                            </h4>
                            <p><i class="far fa-calendar-alt me-1"></i> {{ $recent->created_at->format('d F, Y') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
