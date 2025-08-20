<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Mail\OtpEmail;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
class AuthForgotPasswordController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $email = $request->input('email');
            $otp = sprintf('%06d', mt_rand(0, 999999));
            $user->otp= $otp;
            $user->save();
            $data = [
                'otp' => $otp,
            ];
            //dispatch(new SendEmailJob($email,$otp));
           Mail::to($email)->send(new OtpEmail($otp));
            $notificationMessage = "Check your email for OTP";
            return redirect()->route('reset.password')->with('notificationMessage', $notificationMessage);
        } else {
            $notificationMessage = "Email does not exist";
            return redirect()->route('login')->with('notificationMessage', $notificationMessage);
        }
    }
    public function ResetPassword()
    {
        return view('auth.Resetpassword');
    }
    public function ResetPasswordGenerate(ResetPasswordRequest $request)
    {
        $otp = str_replace('-', '', $request->input('otp'));
        $user = User::where('otp',$otp)->first();
        if($user)
        {
            $password = Hash::make($request->input('password'));
            $user->password = $password;
            $user->otp=null;
            $user->save();
            $notificationMessage = "Password change Successfully";
            return redirect()->route('login')->with('notificationMessage', $notificationMessage);
        }
        $notificationMessage = "Incorrect otp";
        return redirect()->route('reset.password')->with('notificationMessage', $notificationMessage);
    }
}
