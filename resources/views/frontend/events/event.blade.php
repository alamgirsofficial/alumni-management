<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title animate__animated animate__fadeIn">আগামী ইভেন্টস</h2>
            <p class="section-subtitle animate__animated animate__fadeIn animate__delay-1s">
                আমাদের আসন্ন কার্যক্রমে অংশগ্রহণ করুন
            </p>
        </div>

        <div class="row g-4">
            @foreach($events as $event)
            <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp animate__delay-1s">
                <div class="event-card" data-aos="fade-up" data-aos-delay="300">

                    <div class="event-header">
                        <i class="far fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F, Y') }}
                    </div>

                    <img src="{{ asset('storage/'.$event->image) }}" class="event-img" alt="{{ $event->title }}">

                    <div class="event-body">
                        <h3 class="event-title">{{ Str::limit(($event->title), 36)}}</h3>
                        <p class="event-location">
                            <i class="fas fa-map-marker-alt"></i> {{ $event->location }}
                        </p>
                        <p class="event-description">
                            {{ Str::limit(strip_tags($event->description), 80) }}
                        </p>
                        <div class="event-meta">
                            <span class="event-badge">রেজিস্ট্রেশন চলছে</span>
                            <span><i class="fas fa-clock"></i> {{ $event->duration ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 text-center py-3">
                        <a href="{{route('viewEvent', $event->id)}}" class="btn btn-primary px-4">
                            <i class="fas fa-info-circle me-2"></i> বিস্তারিত
                        </a>

                        @if($event->registrations->isEmpty())
                        <button class="btn btn-outline-primary px-4 ms-2"
                            data-bs-toggle="modal"
                            data-bs-target="#registerModal{{ $event->id }}">
                            <i class="fas fa-user-plus me-2"></i> রেজিস্টার করুন
                        </button>
                        @else
                        {{-- যদি আগে রেজিস্টার করা থাকে --}}
                        <button class="btn btn-success px-4 ms-2" disabled>
                            ✅ Already Registered
                        </button>
                        @endif

                    </div>
                </div>
            </div>
@include('frontend.events.register')

            @endforeach



</section>