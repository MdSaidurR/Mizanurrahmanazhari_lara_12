<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{



    public function index(Request $request){
        $bookings = Booking::latest();
        if(!empty($request->get('keyword'))){
            $bookings = $bookings->where('email','like','%'.$request->get('keyword').'%');
        }

        $bookings = $bookings->paginate(10);

        return view('admin.booking.list',compact('bookings'));
    }

    public function booking_store(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:15',
        'country' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'event_type' => 'required|string|max:255',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'required|string|max:500',
        'ordinance_type' => 'required|string|max:255',
        'vanue_capacity' => 'required|integer|min:1',
        'vanue_address' => 'required|string|max:500',
        'necessity' => 'required|string|max:500',
        'agreement' => 'required|accepted', // Ensures the agreement checkbox is checked
    ]);

    // Create a new event instance and set the attributes
    $event = new Booking();
    $event->name = $request->name;
    $event->email = $request->email;
    $event->phone = $request->phone;
    $event->country = $request->country;
    $event->city = $request->city;
    $event->event_type = $request->event_type;
    $event->start_date = $request->start_date;
    $event->end_date = $request->end_date;
    $event->reason = $request->reason;
    $event->ordinance_type = $request->ordinance_type;
    $event->vanue_capacity = $request->vanue_capacity;
    $event->vanue_address = $request->vanue_address;
    $event->necessity = $request->necessity;
    $event->agreement = $request->has('agreement') ? 1 : 0;  // Save the agreement status


    // Save the event data to the database
    $event->save();

    // Redirect to the event list page with a success message
    return redirect()->back()->with('success', 'Event has been successfully created.');
}

public function show($id){
    $booking = Booking::find($id);
    return view('admin.booking.show',compact('booking'));
  }


}
