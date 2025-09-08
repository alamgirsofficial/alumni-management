@extends('frontend.include.master')

@section('title', $event->title . ' | ইভেন্টস সম্পর্কে জানুন')

<link href="{{ asset('assets/css/blog.css') }}" rel="stylesheet">

@section('content')
<div class="blog-header">
    <div class="container">
        <h1>{{ $event->title }}</h1>
    </div>
</div>

<div class="container blog-container">
    <div class="row">
        <!-- Main Event Content -->
        <div class="col-lg-8">
            <div class="blog-card">

                <div class="blog-img">
                    <img src="{{ asset('storage/'.$event->image) }}" class="event-img" alt="{{ $event->title }}">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> {{ $event->event_date->format('d F, Y') }}</span>
                        <span><i class="far fa-user"></i> {{ $event->user_name ?? 'Admin' }}</span>
                    </div>
                    <div class="blog-description">
                        {!! $event->description !!}
                    </div>
                </div>
                <div class="d-flex justify-content-between px-3 pb-3">

                    <a href="{{ route('event-page') }}" class="btn btn-primary px-4">
                        <i class="fas fa-arrow-left me-2"></i> Back to Events
                    </a>
             @auth
                    @if($event->registrations->isEmpty())
                    <button class="btn btn-outline-primary px-4 ms-2"
                        data-bs-toggle="modal"
                        data-bs-target="#registerModal{{ $event->id }}">
                        <i class="fas fa-user-plus me-2"></i> রেজিস্টার করুন
                    </button>
                    @else
                    {{-- যদি আগে রেজিস্টার করা থাকে --}}
                    <button class="btn btn-success px-4 ms-2" disabled>
                        ✅ Already Registered
                    </button>
                    @endif
                    @else
                    <a href="{{route('login')}}" class="btn btn-warning px-4 ms-2"> Login to Register</a>
                @endauth
                </div>
            </div>
        </div>
      @auth
        @include('frontend.events.register')
  @endauth

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sidebar">
                <h3 class="sidebar-title">সাম্প্রতিক ইভেন্ট</h3>
                @foreach($recentEvent as $recent)
                <div class="recent-post">
                    <div class="recent-post-img">
                        <img src="{{ asset('storage/'.$recent->image) }}" class="event-img" alt="{{ $recent->title }}">>
                    </div>
                    <div class="recent-post-content">
                        <h4>
                            <a href="{{ route('viewEvent', $recent->id) }}">
                                {{ $recent->title }}
                            </a>
                        </h4>
                        <p>
                            <i class="far fa-calendar-alt me-1"></i>
                            {{ $recent->event_date->format('d F, Y') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection