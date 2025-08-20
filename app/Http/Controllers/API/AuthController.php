<?php

namespace App\Http\Controllers\Api;
use App\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function forget_view()
    {
        return view('auth.forgetpassword');
    }
    public function createregistration()
    {
        return View('auth.register');
    }
    public function view_login()
    {
        return view('auth.login');
    }
    protected function login(LoginRequest $request)
    {
        if(Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')])){
            $user = Auth::user();
            $token = $user->createToken('Token')->accessToken;
            if ($user->type=="Admin")
            {
                $notificationMessage = "login success";
                return response()->json([
                    'message' => $notificationMessage,
                    'token' => $token,
                    'user'   => new UserResource($user)
                ]);
            }
            else
            {
                $notificationMessage = "login success";
                return response()->json([
                    'message' => $notificationMessage,
                    'token' => $token,
                    'user'   => new UserResource($user)
                ]);
            }
        }
        else{
            return response()->json(['message'=>'Unauthorised'], 401);
        }
    }
    public function Registration(Request $request)
    {
         $validator = Validator::make($request->all(), [
        'name' => 'required|regex:/^[A-Za-z\s]+$/|min:3|max:40',
        'email' => 'required|email|unique:users',
        'phone_number' => 'required|regex:/^[0-9]{8,}$/|unique:users',
        'password' => 'required|min:8|regex:/^(?=.*[A-Za-z])(?=.*\d)/',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }
        $attribute = $request->all();
        $attribute['password'] = Hash::make($attribute['password']);
        $attribute['type'] = "Agent";
        $attribute['phone_number'] = $request->input('phone_number');
        $attribute['commission_percentage'] = 40;
        $attribute['added_by_id'] = 1000154;
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture)
        {
            $publicPath = public_path('ProfilePicture');
            $profilePictureName = time().'.'.$profilePicture->getClientOriginalExtension();
            $profilePicture->move($publicPath, $profilePictureName);
            $attribute['profile_picture'] = $profilePictureName;
        }
        $user = User::create($attribute);
        $userRole = Role::whereName('User')->first();
        $user->roles()->attach($userRole);
        if ($user) {
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
            ]);
            $token = $user->createToken('Token')->accessToken;
            $notificationMessage = "User registration successful. Please log in.";
             return response()->json([
                'message' => $notificationMessage,
                'user' => new UserResource($user),
                'Token'   => $token
            ]);
        } else {
            // User creation failed, so return to the login page with an error message
            $notificationMessage = "User registration failed. Please try again.";
             return response()->json([
                'message' => $notificationMessage,
            ]);
        }
        
    }
    public function destroy()
    {
        $user = Auth::user();
        Session::invalidate();
        Session::regenerate();
        $user->tokens->each(function ($token, $key) {
            $token->delete();
        });
        return 0;
    }
    public function index()
    {
        if($userId = auth()->user()->type == "Admin")
        {
            return redirect()->route('admin.dashboard');
        }else
        {
            return redirect()->route('user.dashboard');

        }
    }
}
