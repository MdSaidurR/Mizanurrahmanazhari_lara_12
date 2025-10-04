@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">PROGRAM BOOKING LIST</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('events.create')}}" class="btn btn-primary">ADD NEW SCHEDULE</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <div class="card">
            <form action="" method="get">
                <div class="card-header">
                    <div class="card-title">
                        <button type="button" onClick="window.location.href='{{ route("videos.index")}}'"
                            class="btn btn-danger btn-sm">Reset</button>
                    </div>
                    <div class="card-tools">
                        <div class="input-group input-group" style="width: 250px;">
                            <input value="{{ Request::get('keyword')}}" type="text" name="keyword"
                                class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default form-control">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card-body table-responsive p-0">
                @if(Session::has('status'))
                <div class="alert alert-dismissible fade show bg-primary" role="alert">
                    {{Session::get('status')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                @endif
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Country</th>
                            <th>City</th>
                            <th>Event Type</th>
                            <th> Propose Date Between</th>
                            <th>Reason</th>
                            <th>Ordinance Type</th>
                            <th>Vanue Capacity</th>
                            <th>Vanue Address</th>
                            <th>Necessity</th>
                            <th>Agreement</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Example dynamic data loop -->
                        @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->name }}</td>
                            <td>{{ $booking->email }}</td>
                            <td>{{ $booking->phone }}</td>
                            <td>{{ $booking->country }}</td>
                            <td>{{ $booking->city }}</td>
                            <td>{{ $booking->event_type }}</td>
                            <td>{{ $booking->start_date }} to {{ $booking->end_date }}</td>
                            <td>{{ $booking->reason }}</td>
                            <td>{{ $booking->ordinance_type }}</td>
                            <td>{{ $booking->vanue_capacity }}</td>
                            <td>{{ $booking->vanue_address }}</td>
                            <td>{{ $booking->necessity }}</td>
                            <td>{{ $booking->agreement == 1 ? 'Agree' : 'Disagree' }}</td>
                            <td>
                                <a href="{{ route('booking.show', $booking->id)}}" class="btn btn-sm btn-primary">View</a>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $bookings->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection
