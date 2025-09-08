@extends('backend.layout.app')
@section('title', 'Blog| List')




@section('content')

           @include('backend.component.blogs.blog-list')
           @include('backend.component.blogs.blog-delete')



@endsection