@extends('backend.layout.app')
@section('title', 'Edit Profile')
@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
<link rel="stylesheet" href="{{asset('assets/css/profile.css')}}" />





@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid py-2">
    <div class="profile-card rounded bg-white p-4">
        <div class="d-flex justify-content-between bg-secondary-subtle rounded p-2 mb-3">
            <h4 class="fw-bold">Edit Profile</h4>
            <a type="button" href="{{route('profile.index')}}" class="btn btn-outline-primary float-end">
                <i class="fa-solid fa-eye"></i> Profile
            </a>
        </div>


        <!-- Accordion for Profile Edit -->
        <div class="accordion" id="editAccordion">


            <!-- Personal info Section start -->
            @include('backend.component.profile.personal-info')
            <!-- Personal info Section  end-->



            <!-- Education Section  start-->
            @include('backend.component.profile.education-info')


            <!-- Experience section start  -->

            @include('backend.component.profile.experience-info')



            <!-- skills interest info info section start  -->
            @include('backend.component.profile.skill-info')
            @include('backend.component.profile.interest-info')



        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
@endsection