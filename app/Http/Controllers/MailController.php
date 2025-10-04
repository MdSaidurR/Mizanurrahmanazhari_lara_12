<?php

namespace App\Http\Controllers;

use App\Mail\FormSubmissionMail;
use App\Mail\QuickMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class MailController extends Controller
{
    public function submitForm(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Get form data
        $formData = [
            'fname' => $request->input('fname'),
            'lname' => $request->input('lname'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
        ];

        // Send email using FormSubmissionMail
        Mail::to('saidur@oictoday.biz')->send(new FormSubmissionMail($formData));

        // Redirect with success message
        return back()->with('success', 'Email sent successfully!');
    }


    public function quickForm(Request $request)
{
    // Validate form inputs
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    // Get form data
    $formData = [
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'subject' => $request->input('subject'),
        'message' => $request->input('message'),
    ];

    try {
        Mail::to('saidur@oictoday.biz')->send(new QuickMail($formData));

        // Return JSON response for AJAX success
        return response()->json([
            'success' => true,
            'message' => 'Email sent successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send email. Please try again later.'
        ], 500);
    }
}
}
