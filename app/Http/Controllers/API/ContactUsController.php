<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactUsRequest;
use App\Mail\ContactUsMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactUsController extends Controller
{
    public function ContactUs(ContactUsRequest $request)
    {
        $name = $request->input('name');
        $email =$request->input('email');
        $phoneNumber = $request->input('phone_number');
        Mail::to(config('mail.from.address'))->send(new ContactUsMail($name,$email,$phoneNumber));
        $notificationMessage = "Email successfully Send";
        return response()->json([
            'message' => $notificationMessage,
        ]);
    }

}
