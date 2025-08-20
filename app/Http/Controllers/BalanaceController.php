<?php

namespace App\Http\Controllers;
use App\Models\PurchaseBalance;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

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
            $payments->remaining_amount -= $request->receive_amount;
            $payments->status = $request->status;
            $payments->save();
        }
        $notification = array(
            'message' => 'Update Balance successfully',
            'alert-type' => 'success',
        );
        return redirect()->route('view.balance.history', ['id' => encrypt($balanceHistory->user_id)])->with($notification);
    }
    public function viewBalanceHistory($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $user = User::find($id);
        $balanceHistory = PurchaseBalance::with('payment')->where('user_id', $id)->get();
        return view('admin.BalanceHistory.balanceRecord', compact('balanceHistory', 'user'));
    }
    public function paypalUpdatedBalance($selectedAmount , $selected_id)
    {
        $balanceHistorys = PurchaseBalance::with('payment')
            ->whereIn('id', $selected_id)
            ->orderByDesc('id')
            ->get();
        foreach ($balanceHistorys as $index => $balanceHistory) {
            if ($balanceHistory->payment->remaining_amount <= 0) {
                // Handle the case where remaining_amount is less than or equal to 0
            } else {
                $payments = $balanceHistory->payment;
                $payments->remaining_amount -= $selectedAmount[$index];
                if ($payments->remaining_amount < 0) {
                    $payments->status = 'complete';
                } else {
                    $payments->status = 'partial';
                }

                $payments->save();
            }
        }

        return true;
    }
}
