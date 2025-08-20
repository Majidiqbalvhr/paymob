<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DingConnectController;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PurchaseBalance;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function adminAgentDashboard()
    {
        $users = User::where('type','User')->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
            ->get()->sortByDesc('id');
        return response()->json([
            'users' => $users,
        ]);
    }
    public function utilityBill()
    {
        return view('admin.services.utilities');
    }
    public function utilityBillTransaction(Request $request)
    {
        $attributes = $request->all();
        $userId = Auth::user()->id;
        $sendCurrencyIos = $request->input('send_currency_ios');
        $productSku = $request->input('product_sku');
        $meterName = $request->input('meter_name');
        $meterId = $request->input('meter_id');
        $transferAmount = $request->input('transfer_amount');
        $phoneNumber = $request->input('phone_number');
        $data = \App\Http\Controllers\AdminController::getBalance();
        if ($data['Balance'] > 0) {
            $apiUrlBase = 'https://api.dingconnect.com/api/V1/SendTransfer';
            $apiUrl = $apiUrlBase;
            $headers = [
                'Content-Type' => 'application/json',
                'api_key' => '6SWaM9D13ZB5k0iwOwvqtk',
            ];
            $data = [
                'SkuCode' => $productSku,
                'SendValue' => (double)$transferAmount,
                'SendCurrencyIso' => $sendCurrencyIos,
                'AccountNumber' => $phoneNumber,
                'DistributorRef' => (string)rand(100, 100000),
                'Settings' => [
                    [
                        'Name' => $meterName,
                        'Value' => $meterId,
                    ],
                ],
                'ValidateOnly' => true,
            ];
            $response = Http::withHeaders($headers)
                ->post($apiUrl, $data);
            $responseData = $response->json();
            if ($response->successful()) {
                $transaction = Transaction::create($attributes);
                $transactionId = $transaction->id;
                $notificationMessage = "Transaction success";
                $transferFee = $request->input('transfer_fee') ?? 0;
                $data = [
                    'transaction_id' => $transactionId,
                    'phone_number' => $phoneNumber,
                    'network_name' => $request->input('network_name'),
                    'country_name' => $request->input('country_name'),
                    'transfer_fee' => $transferFee,
                    'transfer_amount' => $transferAmount,
                    'product_sku' => $productSku,
                    'agent_name' => auth()->user()->name,
                    'agent_email' => auth()->user()->email,
                    'product_name' => $request->input('product_name'),
                    'product_category' => "Electricity Bill",
                    'receiving_currency_ios' => $responseData['TransferRecord']['Price']['ReceiveCurrencyIso'],
                    'sending_currency_ios' => $responseData['TransferRecord']['Price']['SendCurrencyIso'],
                    'receive_value' => $responseData['TransferRecord']['Price']['ReceiveValue'],
                ];
                $invoiceData = Invoice::create($data);
                return response()->json([
                    'invoiceData' => $invoiceData,
                ]);
            } else {
                $notificationMessage = "HTTP Requed faild";
            }
            return response()->json([
                'message' => $notificationMessage,
            ]);
        }
    }
    public function index()
    {
        $users = User::where('type','User')->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
            ->withCount('transactions')
            ->get();
        $monthlyTotals = $this->Cashfalow($users);
        $topNetworks = $this->topProduct();
        $daySums = $this->utilityTopUp();
        $data = AdminController::getBalance();
        $outstandingBalance = Payment::sum('remaining_amount');
        $totalTransaction = Transaction::count();
        $transactions = Transaction::with('invoice')->latest()->take(5)->get();
        return response()->json([
            'users' => $users,
            'data' => $data,
            'outstandingBalance' => $outstandingBalance,
            'totalTransaction' => $totalTransaction,
            'topNetworks' => $topNetworks,
            'transactions' => $transactions,
            'monthlyTotals' => $monthlyTotals,
            'daySums' => $daySums,
        ]);
    }
    public function Cashfalow($users)
    {
        $monthlyTotals = [];
        foreach ($users as $user) {
            foreach ($user->purchaseBalance as $transaction) {
                $date = $transaction->created_at; // Assuming you have a created_at field in transactions
                $month = date('n', strtotime($date));
                $monthName = date('M', strtotime($date));
                if (!isset($monthlyTotals[$monthName . 'PurchaseAmount' . $month])) {
                    $monthlyTotals[$monthName . 'PurchaseAmount' . $month] = 0;
                }
                if (!isset($monthlyTotals[$monthName . 'ReceiveAmount' . $month])) {
                    $monthlyTotals[$monthName . 'ReceiveAmount' . $month] = 0;
                }
                $monthlyTotals[$monthName . 'PurchaseAmount' . $month] += $transaction->purchase_amount;
                $monthlyTotals[$monthName . 'ReceiveAmount' . $month] += $transaction->payment->receive_amount;
            }
        }
        return $monthlyTotals;
    }
    public function topProduct()
    {
        $topNetworks = Invoice::select('network_name', DB::raw('COUNT(*) as count'))
            ->groupBy('network_name')
            ->havingRaw('count > 0')
            ->orderByDesc('count')
            ->limit(5)
            ->get();
        return $topNetworks;
    }
    public function utilityTopUp()
    {
        $daySums = []; // Initialize an array to store the sums for each day and product category
        $currentDate = Carbon::now()->format('Y-m-d H:i:s');
        $startDate = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');
        $MonthlyTransactions = Transaction::whereBetween('created_at', [$startDate, $currentDate])
            ->get();
        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $currentDate = Carbon::now();
        // weekly record
        for ($i = 0; $i < 31; $i++) {
            $day = $currentDate->format('Y-m-d');

            // Filter transactions for the current day
            $dailyTransactions = $MonthlyTransactions->filter(function ($transaction) use ($day) {
                return $transaction->created_at->format('Y-m-d') === $day;
            });
            $mobileTopUpSum = $dailyTransactions->where('invoice.product_category', 'Mobile TopUp')->sum('transfer_amount');
            $electricityBillSum = $dailyTransactions->where('invoice.product_category', 'Electricity Bill')->sum('transfer_amount');

            // Store the results for the current day
            $daySums[$day] = [
                $day . "MobileTopUp" => $mobileTopUpSum,
                $day . "ElectricityBill" => $electricityBillSum,
            ];
            $currentDate->subDay();
        }
        return $daySums;
    }
    public function AddMoney(Request $request)
    {
        $wallet = new Wallet();
        $userId = auth()->user()->id;
        $wallet = $wallet->where('user_id', $userId)->first();
        $wallet->balance = isset($wallet->balance) ? $wallet->balance + $request->balance : $request->balance;
        $wallet->updated_at = date('Y-m-d H:i:s');
        $wallet->save();
        $purchaseBalance = new PurchaseBalance();
        $purchaseBalance->purchase_amount =  $request->balance;
        $purchaseBalance->purchase_reference =  (string)rand(100, 100000);
        $purchaseBalance->total =  $request->balance;
        $purchaseBalance->user_id =  $userId;
        $purchaseBalance->save();
        $payment = new Payment();
        $payment->receive_amount = $request->balance;
        $payment->remaining_amount = 0;
        $payment->status = "complete";
        $payment->purchase_id  = $purchaseBalance->id;
        $payment->save();
        $notification = array(
            'message' => 'Money Added Successfull',
            'alert-type' => 'success',
        );
        return response()->json([
            'message' => $notification,
            'purchaseBalance' => $purchaseBalance,
            'payment'   => $payment
        ]);
    } // End Method

    public function EditProfile($id)
    {
//        $id = Crypt::decrypt($encryptedId);
        $userData = User::where('id', $id)
            ->with('wallet')
            ->first();
        return response()->json([
            'userData' => $userData,
        ]);
    }

    public function DeleteProfile($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $wallet = Wallet::where('user_id', $id)->first();
        $balanceHistory = PurchaseBalance::with('payment')->where('user_id', $id)->get();
        $user = User::find($id);

        if ($user) {
            $transactions = $user->transactions;
            foreach ($transactions as $transaction) {
                $transaction->invoice->delete();
                $transaction->delete();
            }
            if ($wallet) {
                $wallet->delete();
            }
            foreach ($balanceHistory as $balance) {
                $balance->payment->delete(); // Delete the related payment
                $balance->delete(); // Delete the PurchaseBalance
            }
            // Delete the profile picture
            if ($user->profile_picture) {
                $publicPath = public_path('ProfilePicture/');
                $oldProfilePicturePath = $publicPath . basename($user->profile_picture);
                if (file_exists($oldProfilePicturePath)) {
                    unlink($oldProfilePicturePath);
                }
            }

            $user->delete();
        }

        $notification = array(
            'message' => 'User deleted successfully',
            'alert-type' => 'success',
        );
        return response()->json([
            'message' => $notification,
        ]);
    }

    public function AddProfile(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required'],
        ]);
        $user = User::create([
            'name' => $request->name,
            'type' => "User",
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'commission_percentage' => $request->commission_percentage,
            'password' => Hash::make($request->password),
        ]);
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'balance' => 0,
        ]);
        $notification = array(
            'message' => 'User create successfully',
            'alert-type' => 'success',
        );
        $userData = User::where('id', $user->id)
            ->with('wallet')
            ->first();
        return response()->json([
            'userData' => $userData,
            'message' => $notification,
        ]);
    }

    public function profile()
    {
        $id = Auth::user()->id;
        $adminData = User::find($id);
        return response()->json([
            'adminData' => $adminData,
        ]);
    }

    public function transferHistory()
    {
        $users = User::with('transactions.invoice')->get()->sortByDesc('id');
        return response()->json([
            'users' => $users,
        ]);
    }

    public function deleteTransaction($id)
    {
//        $id = Crypt::decrypt($encryptedId);
        $invoice = Invoice::where('transaction_id',$id)->first();
        $invoice->delete();
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        $notificationMessage = "Transaction Deleted Successfully";
        return response()->json([
            'message' => $notificationMessage,
        ]);
    }

    public function transferTopUp(Request $request)
    {
        $attributes = $request->all();
        $userId = Auth::user()->id;
        $attributes['user_id'] = $userId;
        $productSku = $request->input('product_sku');
        $transferAmount = $request->input('transfer_amount');
        $sendCurrencyIos = $request->input('send_currency_ios');
        $phoneNumber = $request->input('phone_number');
        $data = AdminController::getBalance();
        if ($data['Balance'] > 0) {
            $apiUrlBase = 'https://api.dingconnect.com/api/V1/SendTransfer';
            $apiUrl = $apiUrlBase;

            $headers = [
                'Content-Type' => 'application/json',
                'api_key' => '6SWaM9D13ZB5k0iwOwvqtk',
            ];
            $data = [
                'SkuCode' => $productSku,
                'SendValue' => (double)$transferAmount,
                'SendCurrencyIso' => $sendCurrencyIos,
                'AccountNumber' => $phoneNumber,
                'DistributorRef' => (string)rand(100, 100000),
                'Settings' => [
                    [
                        'Name' => 'string',
                        'Value' => 'string',
                    ],
                ],
                'ValidateOnly' => true,
                'BillRef' => 'string',
            ];
            $response = Http::withHeaders($headers)
                ->post($apiUrl, $data);
            $responseData = $response->json();
            if ($response->successful()) {
                $transaction = Transaction::create($attributes);
                $transactionId = $transaction->id;
                $notificationMessage = "Transaction success";
                $transferFee = $request->input('transfer_fee') ?? 0;
                $data=[
                    'transaction_id' => $transactionId ,
                    'phone_number' => $phoneNumber,
                    'network_name' => $request->input('network_name'),
                    'country_name' => $request->input('country_name'),
                    'transfer_fee' => $transferFee,
                    'transfer_amount' => $transferAmount,
                    'product_sku' => $productSku,
                    'agent_name' => auth()->user()->name,
                    'agent_email' => auth()->user()->email,
                    'product_name' => $request->input('product_name'),
                    'product_category' => "Mobile TopUp",
                    'receiving_currency_ios' => $responseData['TransferRecord']['Price']['ReceiveCurrencyIso'],
                    'sending_currency_ios' => $responseData['TransferRecord']['Price']['SendCurrencyIso'],
                    'receive_value' => $responseData['TransferRecord']['Price']['ReceiveValue'],
                ];
                $invoiceData = Invoice::create($data);
                return response()->json([
                    'invoiceData' => $invoiceData,
                ]);
            } else {
                $errorMessage = "HTTP Request Failed with status code: " . $response->status();
                $notificationMessage = $errorMessage;
            }
        }
        else
        {
            $notificationMessage = "Transaction not allowed: Insufficient balance.";
        }
        return response()->json([
            'message' => $notificationMessage,
        ]);
    }

    public function countryData()
    {
        $countryData = new DingConnectController();
        $countryData = $countryData->getcountry();
        $users = auth()->user();
        return response()->json([
            'countryData' => $countryData,
            'users' => $users,
        ]);
    }

    public static function getBalance()
    {
        $apiUrl = 'https://api.dingconnect.com/api/V1/GetBalance';

        // Headers for the API request
        $headers = [
            'content-type' => 'application/json',
            'api_key' => '6SWaM9D13ZB5k0iwOwvqtk', // Replace with your actual Authorization token
        ];

        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        return $data;
    }
}
