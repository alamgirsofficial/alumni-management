@extends('backend.layout.app')
@section('title', 'Edit About Us')

@section('content')
<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>

<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-success text-white rounded-top">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Update About Us</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('about.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">About Title</label>
                            <input type="text" class="form-control shadow-sm" id="title" name="title" 
                                   value="{{ $about->title ?? 'About Us' }}" placeholder="Enter about title" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">About Description</label>
                            <textarea class="form-control shadow-sm" id="description" name="description" required>
                                {{ $about->description ?? '' }}
                            </textarea>
                        </div>   

                        <!-- Mission -->
                        <div class="mb-3">
                            <label for="mission" class="form-label fw-bold">Our Mission</label>
                            <textarea class="form-control shadow-sm" id="mission" name="mission" required>
                                {{ $about->mission ?? ''}}
                            </textarea>
                        </div> 

                        <!-- Vision -->
                        <div class="mb-3">
                            <label for="vision" class="form-label fw-bold">Our Vision</label>
                            <textarea class="form-control shadow-sm" id="vision" name="vision" required>
                                {{ $about->vision ?? ''}}
                            </textarea>
                        </div>                

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('about-page') }}" class="btn btn-secondary px-4">
                                <i class="bi bi-arrow-left-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save"></i> Update About
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize CKEditor for all fields
    ['#description', '#mission', '#vision'].forEach(selector => {
        ClassicEditor
            .create(document.querySelector(selector), {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', '|',
                        'bulletedList', 'numberedList', '|',
                        'undo', 'redo'
                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
    });
</script>
@endsection
