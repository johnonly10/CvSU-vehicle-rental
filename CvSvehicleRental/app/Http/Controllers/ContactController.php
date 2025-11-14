<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Show the contact form.
     */
    public function showForm()
    {
        return view('contact_us');
    }

    /**
     * Store the contact form submission.
     */
    public function store(Request $request)
    {
    
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            // 'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create([
            'name'    => $request->input('name'),
            'email'   => $request->input('email'),
            'phone'   => $request->input('phone'),
            // 'subject' => $request->input('subject'),
            'message' => $request->input('message'),
        ]);

        
        return redirect()->route('home.contact')->with('success', 'Thank you! We have received your message.');
    }
}
