<?php

namespace App\Http\Controllers;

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

    public function shopCompanyInfo(Request $request)
    {
        $user = User::find($request->user()->id);
        $user->shop_company_name = $request->shop_company_name;
        $user->shop_company_address = $request->shop_company_address;
        $user->codice_fiscal = $request->codice_fiscal;
        $user->piva_number = $request->piva_number;
        $user->pec_id = $request->pec_id;
        $user->codice_univoco = $request->codice_univoco;
        $user->save();
        if ($user) {
            return redirect()->back()->with('notificationMessage', 'Company Info Updated Successfully');
        }
    }
}
