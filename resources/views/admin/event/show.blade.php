@extends('admin.layouts.app')

@section('content')

<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Event Details</h1>
							</div>
							<div class="col-sm-6 text-right">
                            <a href="{{ route('events.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">

					<!-- Default box -->
					<div class="container-fluid">

						<div>
					 @if(!empty($event->image))
                       <div>
                          <img class="img-fluid" src="{{ asset('uploads/eventschedule/'.$event->image)}}" alt="" >
                       </div>
                     @endif
					</div>
                        <div class="topTitle mb-20">
                        {{$event->title}}
                        </div>

						<div class="subTitle mb-20">
                        {{$event->vanue}}
                        </div>
                        <div class="subTitle mb-20">
                            {{$event->event_date}}

                            <p id="din"></p> <p id="gonta"></p> <p id="min"></p> <p id="second"></p>
                            </div>


						 <div class="newsDescription">
                         {!! $event->description !!}
                         </div>

					</div>
					<!-- /.card -->
				</section>

@endsection

@section('customJs')

<script>
    // Get event date from Laravel (passed in the view)
    const eventDate = "{{ $event->event_date }}";

    function updateCountdown() {
        const now = moment();
        const eventTime = moment(eventDate);
        const duration = moment.duration(eventTime.diff(now));

        // Check if the event is expired
        if (duration.asMilliseconds() <= 0) {
            document.getElementById('countdown').innerHTML = "Event Expired";
            document.getElementById('din').innerHTML = "";
            document.getElementById('gonta').innerHTML = "";
            document.getElementById('min').innerHTML = "";
            document.getElementById('second').innerHTML = "";
            return;
        }

        const days = Math.floor(duration.asDays());
        const hours = duration.hours();
        const minutes = duration.minutes();
        const seconds = duration.seconds();

        // Update the countdown elements
        document.getElementById('din').innerHTML = `${days}`;
        document.getElementById('gonta').innerHTML = `${hours}`;
        document.getElementById('min').innerHTML = `${minutes}`;
        document.getElementById('second').innerHTML = `${seconds}`;
    }

    // Update countdown every second
    setInterval(updateCountdown, 1000);
</script>

@endsection

