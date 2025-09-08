@extends('frontend.include.master')
@section('title','আমাদের সাথে যোগাযোগ করুন')


@section('content') 

   @include('frontend.component.breadcrumb', [
    'items' => $breadcrumbs,
    'bg_image' => 'about-bg.jpg'
])

    @include('frontend.component.contact')


    

@endsection