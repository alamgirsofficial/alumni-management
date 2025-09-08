<!-- Registration Modal -->
<div class="modal fade" id="registerModal{{ $event->id }}" tabindex="-1" aria-labelledby="registerModalLabel{{ $event->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="card shadow-lg border-0">

                <div class="card-header bg-success text-white">
                    <h4 class="mb-0" id="registerModalLabel{{ $event->id }}">
                        Register for :- {{$event->title}}
                    </h4>
                </div>

                <div class="card-body">
                    @auth
                        <form action="{{ route('event.register.store', $event->id) }}" method="POST">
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
                                <input type="text" name="trx_id" class="form-control" placeholder="Enter trx_id (Must be Submit)">
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success me-2">Confirm Registration</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning text-center">
                            Please <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login</a> to register for this event.
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
