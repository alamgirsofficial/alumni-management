@extends('backend.layout.app')
@section('title', 'Edit Blog ')



@section('content')
<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable {
        min-height: 200px;
    }

    .card-header {
        background-color: #198754 !important;
    }
</style>

<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-success bg-opacity-50 text-white">
                    <h4 class="mb-0">Update Blog Post</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Title -->
    <div class="mb-3">
        <label for="title" class="form-label">Post Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ $blog->title }}" required>
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label for="description" class="form-label">Post Description</label>
        <textarea class="form-control" id="description" name="description" required>{{ $blog->description }}</textarea>
    </div>

    <!-- Image -->
    <div class="mb-3">
        <label for="image" class="form-label">Change Image (optional)</label><br>
        @if($blog->image)
            <img src="{{ asset('storage/blog/'.$blog->image) }}" width="100" class="mb-2">
        @endif
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Update Post</button>
    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Cancel</a>
</form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap & CKEditor JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialize CKEditor
    ClassicEditor
        .create(document.querySelector('#description'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', '|',
                    //'bold', 'italic', 'underline', '|',
                    'bulletedList', 'numberedList', '|',
                    // 'alignment', '|',
                    'undo', 'redo'
                ]
            },
            placeholder: 'Write your blog content here...'
        })
        .catch(error => {
            console.error(error);
        });
</script>



@endsection