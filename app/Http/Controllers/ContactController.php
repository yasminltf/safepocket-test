<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public string $officialEmail = 'Support@SafePocket.eu';

    public function send(Request $request)
    {
        Log::info('user with email address : '.$request->input('email').' tried to sent message : '.$request->input('message'));

        $validated = $request->validate([
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        Mail::to($this->officialEmail)
            ->send(new ContactMessageMail($validated['email'], $validated['message']));

        return back()->with('success', 'Message sent successfully!');
    }
}
