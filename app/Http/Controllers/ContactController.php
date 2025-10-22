<?php

namespace App\Http\Controllers;
 use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show the contact form
    public function index()
    {
        $messages = Message::all(); // Get all messages
        return view('admin.messages.index', compact('messages'));
    }

public function show() {
    $messages = Message::all(); // This is a collection
    return view('admin.messages.show', compact('messages'));
}
public function store(Request $request)
{
    $request->validate([
        'phone' => ['required', 'regex:/^[0-9]{10,15}$/'],
    ]);

    // save data...
}
public function send(Request $request)
    {
        // Validate the request
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone' => 'required|digits_between:10,15',


            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        

        // Save the message to the database
        Message::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone' =>  $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

}