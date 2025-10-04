<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;


class SubscriptionController extends Controller
{

  public function store(Request $request)
    {
        try {

            $request->validate([
                'email' => 'required|email',
            ]);


            if (Subscription::where('email', $request->email)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already subscribed.',
                ], 409); // 409 Conflict
            }


            $subscription = new Subscription();
            $subscription->email = $request->email;
            $subscription->save();

            return response()->json([
                'success' => true,
                'message' => 'Subscription successful!',
                'data' => $subscription,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Subscription failed. Please try again.',
            ], 500);
        }
    }

     public function index(Request $request)
        {

            $query = Subscription::query();
            if ($request->filled('keyword')) {
                $query->where('name', 'like', '%' . $request->keyword . '%');
            }

            $subscribers = $query->latest('id')->paginate(20);

            return view('admin.subscriber.list', compact('subscribers'));
        }


        public function notification()
            {
                return view('admin.subscriber.notification');
            }

    public function sendEmail(Request $request)
        {

            $request->validate([
                'subject' => 'required|string|max:255',
                'email_body' => 'required|string',
            ]);


            $subscribers = Subscription::all();

            if ($subscribers->isEmpty()) {
                return back()->with('error', 'No subscribers found.');
            }

            foreach ($subscribers as $subscriber) {
                $subscriberName = $subscriber->name ?: ucfirst(explode('@', $subscriber->email)[0]);
                Mail::to($subscriber->email)->send(
                    new NotificationMail($subscriberName, $request->input('email_body'), $request->input('subject'))
                );
            }

            return back()->with('status', 'Email sent to all subscribers successfully!');
        }

}
