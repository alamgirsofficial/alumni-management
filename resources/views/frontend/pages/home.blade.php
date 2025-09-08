@extends('frontend.include.master')
@section('title','প্রাক্তন শিক্ষার্থী পরিষদ | উপকূলীয় আদর্শ উচ্চ বিদ্যালয়')
@section('content')


@include('frontend.component.hero')

@include('frontend.component.counter')
<!-- About section start -->
<section id="about" class="py-5">
    <div class="container-fluid">
        <div class="event-content">
            <h2 class="section-title text-center">{{ $about->title ?? 'About Us' }}</h2>
            <div class="text-left">
                {!! Str::limit($about->description ?? '', 450, '   ...') !!}
            </div>
            <a href="{{ route('about-page') }}" class="btn btn-primary mt-3">আরও পড়ুন</a>
        </div>
    </div>
</section>

@include('frontend.component.feature')
@include('frontend.events.event')
@include('frontend.component.blog')
@include('frontend.component.gallery')
@include('frontend.component.testimonial')






@endsection