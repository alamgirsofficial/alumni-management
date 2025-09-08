@extends('backend.layout.app')
@section('title', 'Create Blog')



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
                        <h4 class="mb-0">Create New Blog Post</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{route('blogs.store')}}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Post Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter post title" required>
                            </div>

                            <!-- Description with Rich Text Editor -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Post Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5" placeholder="Write something..."></textarea>
                            </div>

                            <!-- Image -->
                            <div class="mb-3">
                                <!-- Image preview  -->
                                <img src="" id="imagePreview" alt="Image Preview" class="mt-2 mb-2" style="display:none; max-width:200px;" />
                                <label for="image" class="form-label">Post Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-success">Create Post</button>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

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



        // Image preview function
        function previewImage(event){
            const input = event.target;
            const preview = document.getElementById('imagePreview');
            if(input.files && input.files[0]){
                const reader = new FileReader();
                reader.onload = function(e){
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>

          

@endsection