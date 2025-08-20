<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Mail\OtpEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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
            return response()->json([
                'message' => $notificationMessage,
            ]);
        } else {
            $notificationMessage = "Email does not exist";
            return response()->json([
                'message' => $notificationMessage,
            ]);
        }
    }
    public function ResetPasswordGenerate(ResetPasswordRequest $request)
    {
        $otp = str_replace('-', '', $request->input('otp'));
        // dd($otp);
        $user = User::where('otp',$otp)->first();
        if($user)
        {
            $password = Hash::make($request->input('password'));
            $user->password = $password;
            $user->otp=null;
            $user->save();
            $token = $user->createToken('Token')->accessToken;
            $notificationMessage = "Password change Successfully";
            return response()->json([
                'token' => $token,
                'user' => new UserResource($user),
                'message' => $notificationMessage,
            ]);
        }
        $notificationMessage = "Incorrect otp";
        return response()->json([
            'message' => $notificationMessage,
        ]);
    }
}
