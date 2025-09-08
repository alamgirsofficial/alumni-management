@extends('frontend.include.master')
@section('title','আমাদের সম্পর্কে জানুন')


<link href="{{ asset('assets/css/blog.css') }}" rel="stylesheet">
@section('content') 

   <!-- @include('frontend.component.breadcrumb', [
    'items' => $breadcrumbs,
    'bg_image' => 'about-bg.jpg'
]) -->

    @include('frontend.component.about')


    

@endsection