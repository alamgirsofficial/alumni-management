@extends('frontend.layout.app')

@section('title', 'Register for ' . $event->title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Register for: {{ $event->title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('events.register.store', $event->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Guests Count</label>
                            <input type="number" name="guest_count" class="form-control" value="0" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Transaction ID (if paid)</label>
                            <input type="text" name="trx_id" class="form-control" placeholder="Enter trx id (optional)">
                            <small class="text-muted">Leave empty if this is a free event.</small>
                        </div>

                        <button type="submit" class="btn btn-success">Confirm Registration</button>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
