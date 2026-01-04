<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function contact(Request $request)
    {
        return view('contact');
    }

    public function storeContact(Request $request)
    {

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'mobile'  => 'required|digits:10',
            'message' => 'required|string',
        ]);

        Contact::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'mobile'  => $request->mobile,
            'message' => $request->message,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Thank you! Your message has been sent successfully.'
        ]);
    }
}
