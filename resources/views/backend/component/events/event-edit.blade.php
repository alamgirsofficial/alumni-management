@extends('backend.layout.app')
@section('title', 'Edit Event')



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
                    <h4 class="mb-0">Update Event Event</h4>
                </div>
                <div class="card-body">
                    <form action="{{route('events.update', $event->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $event->id }}">

                        <!-- Title -->
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Event Title</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ old('title', $event->title) }}" placeholder="Enter event title" required>
                        </div>

                        <div class="row">
                            <!-- event category  -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Event Category</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="" disabled>ইভেন্ট নির্বাচন করুন</option>
                                        <option value="সেমিনার" {{ $event->category == 'সেমিনার' ? 'selected' : '' }}>সেমিনার</option>
                                        <option value="কর্মশালা" {{ $event->category == 'কর্মশালা' ? 'selected' : '' }}>কর্মশালা</option>
                                        <option value="খেলাধুলা" {{ $event->category == 'খেলাধুলা' ? 'selected' : '' }}>খেলাধুলা</option>
                                        <option value="নেটওয়ার্কিং" {{ $event->category == 'নেটওয়ার্কিং' ? 'selected' : '' }}>নেটওয়ার্কিং</option>
                                        <option value="পুনর্মিলনী" {{ $event->category == 'পুনর্মিলনী' ? 'selected' : '' }}>পুনর্মিলনী</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- event date  -->
                                <div class="mb-3">
                                    <label for="date"> Event Date</label>
                                    <input type="date" class="form-control" id="date" name="date" value="{{old('date', $event->event_date)}}" placeholder="Enter event date" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Event location  -->
                                <div class="mb-3">
                                    <label for="location">Event Location</label>
                                    <input type="text" class="form-control" id="location" name="location" value="{{old('location', $event->location)}}" placeholder="Enter event location" required>
                                </div>
                            </div>

                        </div>


                        <!-- Description with Rich Text Editor -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Event Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $event->description) }}</textarea>
                        </div>



                        <!-- Image -->
                        <div class="mb-3">
                            <!-- Image preview  -->
                            <label for="image" class="form-label"> Change Event Image (Optional)</label>
                            @if($event->image)
                            <img src="{{ asset('storage/'.$event->image) }}" width="100" class="mb-2">
                            @endif

                            <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-success">Update Event</button>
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
            placeholder: 'Write your event content here...'
        })
        .catch(error => {
            console.error(error);
        });



    // Image preview function
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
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