<?php

namespace App\Http\Controllers;
use App\Mail\ContactUsMail;
use Symfony\Component\Mime\Email;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Http\Requests\ContactUsRequest;
use Illuminate\Mail\Message;


class ContactUsController extends Controller
{
    public function ContactUs(ContactUsRequest $request)
    {
        $name = $request->input('name');
        $email =$request->input('email');
        $phoneNumber = $request->input('phone_number');
        Mail::to(config('mail.from.address'))->send(new ContactUsMail($name,$email,$phoneNumber));
        $notificationMessage = "Email successfully Send";
        return redirect()->route('/')->with('notificationMessage', $notificationMessage);
    }
}
