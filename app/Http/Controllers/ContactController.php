<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact'); // შენი არსებული contact.blade.php
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'user_message' => 'required|string'
        ]);
    
        Mail::send('emails.contact', $data, function($mail) use ($data) {
            $mail->to('giorgi@chelidze.ge')
                 ->subject('ახალი კონტაქტ შეტყობინება');
        });
    
        return back()->with('success', 'შეტყობინება წარმატებით გაიგზავნა!');
    }
    
}
