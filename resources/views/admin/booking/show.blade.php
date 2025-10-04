@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Booking Details</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('booking.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>

    <div class="card my-4">
        <div class="card-body">
            @if($booking)
                <table class="table mb-2">
                    <tr>
                        <th>Contact Person Name</th>
                        <td>{{ $booking->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $booking->email }}</td>
                    </tr>

                    <tr>
                        <th>Phone</th>
                        <td>{{ $booking->phone }}</td>
                    </tr>

                    <tr>
                        <th>Country</th>
                        <td>{{ $booking->country }}</td>
                    </tr>

                    <tr>
                        <th>City</th>
                        <td>{{ $booking->city }}</td>
                    </tr>

                    <tr>
                        <th>Booking Type</th>
                        <td>{{ $booking->event_type }}</td>
                    </tr>

                    <tr>
                        <th>Program Propose date Between</th>
                        <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d-m-Y') }} To {{ \Carbon\Carbon::parse($booking->end_date)->format('d-m-Y') }} </td>
                    </tr>


                    <tr>
                        <th>Reason</th>
                        <td>{{ $booking->reason }}</td>
                    </tr>

                    <tr>
                        <th>Ordinance Type</th>
                        <td>{{ $booking->ordinance_type }}</td>
                    </tr>

                    <tr>
                        <th>Venue Capacity</th>
                        <td>{{ $booking->vanue_capacity }}</td>
                    </tr>

                    <tr>
                        <th>Venue Address</th>
                        <td>{{ $booking->vanue_address }}</td>
                    </tr>

                    <tr>
                        <th>Necessity</th>
                        <td>{{ $booking->necessity }}</td>
                    </tr>

                    <tr>
                        <th>Agreement</th>
                        <td>{{ $booking->agreement ? 'Yes' : 'No' }}</td>
                    </tr>
                </table>
            @else
                <div class="alert alert-danger">Booking not found.</div>
            @endif
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->

@endsection
