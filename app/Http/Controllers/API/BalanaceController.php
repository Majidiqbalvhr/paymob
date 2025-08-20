<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseBalance;
use App\Models\User;
use Illuminate\Http\Request;

class BalanaceController extends Controller
{
    public function updateBalanceHistory(Request $request)
    {
        $balanceHistory = PurchaseBalance::with('payment')->where('id', $request->balance_id)->first();
        if ($balanceHistory->payment->remaining_amount == 0)
        {
            $notification = array(
                'message' => 'User already paid all amount',
                'alert-type' => 'success',
            );
        }
        $payments = $balanceHistory->payment;
        if ($request->status === "partial" || $request->status === "complete") {
            $payments->receive_amount -= $request->receive_amount;
            $payments->remaining_amount -= $request->receive_amount;
            $payments->status = $request->status;
            $payments->save();
        }
        $notification = array(
            'message' => 'Update Balance successfully',
            'alert-type' => 'success',
        );
        return response()->json([
            'payments' => $payments,
            'message' => $notification,
        ]);
    }
    public function viewBalanceHistory($id)
    {
//        $id = Crypt::decrypt($encryptedId);
        $user = User::find($id);
        $balanceHistory = PurchaseBalance::with('payment')->where('user_id', $id)->get();
        return response()->json([
            'balanceHistory' => $balanceHistory,
        ]);
    }
}
