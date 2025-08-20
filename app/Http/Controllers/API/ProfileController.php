<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit($id)
    {
        $user=User::findorFail($id);
        return response()->json([
            'user' => new UserResource($user),
        ]);

    }
    public function update(Request $request,$id)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);
        $user = User::find($id);
        $user->fill($validatedData);
        $user->save();
        return response()->json([
            'user' => new UserResource($user),
        ]);
    }
    public function destroy($id)
    {
        $user = User::findorFail($id);
        $user->delete();
        return response()->json([
            'user' => new UserResource($user),
        ]);
    }
}
