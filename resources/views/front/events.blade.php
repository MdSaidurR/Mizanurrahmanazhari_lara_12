@extends('front.layouts.app-intro')

@section('content')

<div class="intro-coverphoto">
    <img src="{{ asset('front-img/events/banner.png')}}" class="img-fluid" alt="mizan vai">
</div>

<section class="event-section  padding-b shape-4">
    <div class="container">

        <div class="event-content tri-shape-2 pattern-2">
            @if($nearest->isNotEmpty())
            @foreach($nearest as $schedule)
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('uploads/eventschedule/'.$schedule->image) }}" class="img-fluid" alt="Event Image">
                </div>
                <div class="col-md-6">
                    <div class="event-top-content">
                        <div class="event-top-content-wrapper">
                            <p class="title"><a href="#">{{ $schedule->title }}</a> </p>
                            <div class="date-count-wrapper">
                                <ul class="lab-ul event-date">
                                    <li><i class="icofont-calendar"></i> <span> {{ \Carbon\Carbon::parse($schedule->event_date)->format('d-m-Y') }} TIME: {{ $schedule->time }}</span></li>
                                    <li><i class="icofont-location-pin"></i> <span>{{ $schedule->vanue }}</span></li>
                                </ul>
                                <ul class="lab-ul event-count" id="countdown-{{ $schedule->id }}">
                                    <li>
                                        <span class="dayl"><p id="din-{{ $schedule->id }}"></p></span>
                                        <div class="count-text">Days</div>
                                    </li>
                                    <li>
                                        <span class="hourl"><p id="gonta-{{ $schedule->id }}"></p></span>
                                        <div class="count-text">Hours</div>
                                    </li>
                                    <li>
                                        <span class="minutel"><p id="min-{{ $schedule->id }}"></p></span>
                                        <div class="count-text">Muni</div>
                                    </li>
                                    <li>
                                        <span class="secondl"><p id="second-{{ $schedule->id }}"></p></span>
                                        <div class="count-text">Seco</div>
                                    </li>
                                </ul>

                                <script>
                                    @foreach($nearest as $schedule)
                                    (function(eventDate, eventId) {
                                        function updateCountdown() {
                                            const now = moment();
                                            const eventTime = moment(eventDate);
                                            const duration = moment.duration(eventTime.diff(now));

                                            // Check if the event is expired
                                            if (duration.asMilliseconds() <= 0) {
                                                document.getElementById('din-' + eventId).innerHTML = "Event Expired";
                                                document.getElementById('gonta-' + eventId).innerHTML = "";
                                                document.getElementById('min-' + eventId).innerHTML = "";
                                                document.getElementById('second-' + eventId).innerHTML = "";
                                                return;
                                            }

                                            const days = Math.floor(duration.asDays());
                                            const hours = duration.hours();
                                            const minutes = duration.minutes();
                                            const seconds = duration.seconds();

                                            // Update the countdown elements
                                            document.getElementById('din-' + eventId).innerHTML = `${days}`;
                                            document.getElementById('gonta-' + eventId).innerHTML = `${hours}`;
                                            document.getElementById('min-' + eventId).innerHTML = `${minutes}`;
                                            document.getElementById('second-' + eventId).innerHTML = `${seconds}`;
                                        }

                                        // Update countdown every second
                                        setInterval(updateCountdown, 1000);
                                    })("{{ \Carbon\Carbon::parse($schedule->event_date)->format('Y-m-d H:i:s') }}", {{ $schedule->id }});
                                @endforeach
                                </script>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>

    </div>

</section>

<div class="container">
 <div class="text-center promo my-4">PREVIOUS EVENTS</div>
    <div class="row g-3">
        @if($eventschedule->isNotEmpty())
        @foreach($eventschedule as $schedule)
        <div class="col-md-4">
            <div class="blog-card p-0 shadow" style="border-bottom: 3px solid #07acf2;">
             <a href="{{ $schedule->link }}" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('uploads/eventschedule/'.$schedule->image) }}" class="img-fluid" alt="mizan vai">
                <div class="blog-body">
                    <h4 class="blog-title">{{ $schedule->title }}</h4>
                    <h6 class="blog-des"> <i class="fa fa-map-marker"> </i> {{ $schedule->vanue }}</h6>
                    <h6 class="read-more"> + WATCH VIDEO</h6>

                </div>
            </a>

            </div>
        </div>
        @endforeach
        @endif

    </div>

    <div class="upcomingEvent">
        <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <hr>
                    </div>
                    <div class="col-md-4">
                        <h5 class="title_for_event text-center"> Previous Events Gallery </h5>
                    </div>
                    <div class="col-md-4">
                        <hr>
                    </div>
                </div>
            </div>

        </div>

    </div>



    <div id="random" class="tab-pane active"> <br>
     <div class="row g-3">
         <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
             <div class="row">
                 <div class="col-md-12 col-6">
                     <div class="photoGallery">

                         <a href="{{ asset('eventImg/1.jpg') }}" class="fancybox" data-fancybox="event-gallery"
                             data-caption="Opening Ceremony - Event 2025" data-id="event-1">
                             <img class="img-fluid" src="{{ asset('eventImg/1.jpg') }}"
                                 alt="Opening Ceremony - Event 2025" style="border-radius:5px;">
                         </a>

                     </div>

                 </div>

                 <div class="col-md-12 col-6 mt-md-3">
                    <div class="photoGallery">

                         <a href="{{ asset('eventImg/2.jpg') }}" class="fancybox" data-fancybox="event-gallery"
                             data-caption="Opening Ceremony - Event 2025" data-id="event-1">
                             <img class="img-fluid" src="{{ asset('eventImg/2.jpg') }}"
                                 alt="Opening Ceremony - Event 2025" style="border-radius:5px;">
                         </a>

                     </div>

                 </div>
             </div>
         </div>

         <div class="col-xxl-4  col-xl-4 col-lg-4 col-md-4">
               <div class="photoGallery">

                         <a href="{{ asset('eventImg/3.jpg') }}" class="fancybox" data-fancybox="event-gallery"
                             data-caption="Opening Ceremony - Event 2025" data-id="event-1">
                             <img class="img-fluid" src="{{ asset('eventImg/3.jpg') }}"
                                 alt="Opening Ceremony - Event 2025" style="border-radius:5px;">
                         </a>

                     </div>
         </div>

         <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">
             <div class="row">
                 <div class=" col-xxl-12  col-xl-12 col-lg-12 col-md-12">
                     <div class="photoGallery">

                         <a href="{{ asset('eventImg/4.jpg') }}" class="fancybox" data-fancybox="event-gallery"
                             data-caption="Opening Ceremony - Event 2025" data-id="event-1">
                             <img class="img-fluid" src="{{ asset('eventImg/4.jpg') }}"
                                 alt="Opening Ceremony - Event 2025" style="border-radius:5px;">
                         </a>

                     </div>
                 </div>
             </div>

             <div class="row mt-3 gx-3">
                 <div class="col-5">
                     <div class="photoGallery">

                         <a href="{{ asset('eventImg/5.jpg') }}" class="fancybox" data-fancybox="event-gallery"
                             data-caption="Opening Ceremony - Event 2025" data-id="event-1">
                             <img class="img-fluid" src="{{ asset('eventImg/5.jpg') }}"
                                 alt="Opening Ceremony - Event 2025" style="border-radius:5px;">
                         </a>

                     </div>
                 </div>

                 <div class="col-7">

                     <div class="photoGallery">

                         <a href="{{ asset('eventImg/6.jpg') }}" class="fancybox" data-fancybox="event-gallery"
                             data-caption="Opening Ceremony - Event 2025" data-id="event-1">
                             <img class="img-fluid" src="{{ asset('eventImg/6.jpg') }}"
                                 alt="Opening Ceremony - Event 2025" style="border-radius:5px;">
                         </a>

                     </div>

                 </div>
             </div>
         </div>
         <!-- Gallery -->

     </div>
 </div>

    <div class="upcomingEvent">
        <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <hr>
                    </div>
                    <div class="col-md-6">
                        <h5 class="title_for_event text-center">Invite Dr. Azhari to Your Event </h5>
                        <p class="text-center description">Submit the Form Below to Request Dr. Azhari’s Participation
                            in Your Event</p>
                    </div>
                    <div class="col-md-3">
                        <hr>
                    </div>
                </div>
            </div>

        </div>

    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
   @endif

    <form action="{{ route('submit.form') }}" method="POST">
        @csrf
        <div id="form1" class="form-container active mt-4">
            <div class="row">
                <!-- Name Field -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="pb-2">First Name *</label>
                        <input type="text" name="fname" class="form-control @error('fname') is-invalid @enderror"
                            value="{{ old('fname') }}" required placeholder=" Enter Your First Name">

                        @error('fname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="pb-2">Last Name *</label>
                        <input type="text" name="lname" class="form-control @error('lname') is-invalid @enderror"
                            value="{{ old('lname') }}"  required placeholder=" Enter Your Last Name">

                        @error('lname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Email Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"  required placeholder=" Enter Your Email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Phone</label>
                        <input type="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}" placeholder=" Enter Your Phone">

                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Subject Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Subject *</label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                            value="{{ old('subject') }}"  required placeholder=" Enter Your Subject">

                        @error('subject')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Message Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Message *</label>
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5"
                             required placeholder=" Enter Your Message" >{{ old('message') }}</textarea>

                        @error('message')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <input class="btn btn-primary" type="submit" value="Submit">
        </div>
    </form>

</div>

@endsection
