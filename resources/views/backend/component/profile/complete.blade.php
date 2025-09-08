@extends('backend.layout.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Complete Your Profile</div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{route('profile.complete.store')}}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="batch" class="form-label">Batch *</label>
                            <input type="text" class="form-control" id="batch" name="batch"
                                value="{{ old('batch', $user->alumniInfo->batch ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="ssc_roll" class="form-label">SSC Roll</label>
                            <input type="text" class="form-control" id="ssc_roll" name="ssc_roll"
                                value="{{ old('ssc_roll', $user->alumniInfo->ssc_roll ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label for="ssc_reg" class="form-label">SSC Registration</label>
                            <input type="text" class="form-control" id="ssc_reg" name="ssc_reg"
                                value="{{ old('ssc_reg', $user->alumniInfo->ssc_reg ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label for="passing_year" class="form-label">Passing Year *</label>
                            <input type="text" class="form-control" id="passing_year" name="passing_year"
                                value="{{ old('passing_year', $user->alumniInfo->passing_year ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nid_birth" class="form-label">NID/Birth Certificate No. *</label>
                            <input type="text" class="form-control" id="nid_birth" name="nid_birth"
                                value="{{ old('nid_birth', $user->alumniInfo->nid_birth ?? '') }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Complete Alumni Info</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection