<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DingConnectController;
use App\Http\Requests\UpdateEmailRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdatePhoneRequest;
use App\Http\Requests\UpdateProfilePictureRequest;
use App\Http\Resources\UserResource;
use App\Models\Invoice;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function updateCredentials(Request $request)
    {
        $user = Auth::user();
        $notificationMessage = [];
        $user->phone_number = $request->input('phone_number') ?? $user->phone_number;
        $user->name = $request->input('name') ?? $user->name;
        $user->email = $request->input('email') ?? $user->email;
        if ($request->has('new_password')) {
            if (!Hash::check($request->input('current_password'), $user->password)) {
                $notificationMessage[] = "Current Password incorrect";
            }
            else
            {
                $user->password = Hash::make($request->input('new_password'));
                $notificationMessage[] = "Current Password changes successfully";
            }
        }
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture) {
            $publicPath = public_path('ProfilePicture/');
            if ($user->profile_picture && file_exists($publicPath . $user->profile_picture)) {
                unlink($publicPath . $user->profile_picture);
                
            }
            $profilePictureName = time() . '.' . $profilePicture->getClientOriginalExtension();
            $profilePicture->move($publicPath, $profilePictureName);
            $user->profile_picture = $profilePictureName;
            $notificationMessage[] = "Profile picture updated successfully";
            
        } else
        {
            $notificationMessage[] = "Profile picture not updated";
        }
        $user->save();
        return response()->json([
            'message' => "profile updated successfully",
            ]);
    }
    public function updateProfilePicture(UpdateProfilePictureRequest $request)
    {
        $user = Auth::user();
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture) {
            $publicPath = public_path('ProfilePicture/');
            $oldProfilePicturePath = $publicPath . basename($user->profile_picture);
            if ($user->profile_picture && file_exists($oldProfilePicturePath)) {
                unlink($oldProfilePicturePath);
            }
            $profilePictureName = time() . '.' . $profilePicture->getClientOriginalExtension();
            $profilePicture->move($publicPath, $profilePictureName);

            $user->profile_picture = $profilePictureName;
            $user->save();
            $notificationMessage = "Profile picture updated successfully";
        } else {
            $notificationMessage = "Profile picture not updated";
        }
        return response()->json([
            'message' => $notificationMessage,
            'user'   => new UserResource($user)
        ]);
    }
    public function UpdatePhoneNumber(UpdatePhoneRequest $request)
    {
        $user = Auth::user();
        $user->phone_number = $request->input('phone_number');
        $user->save();
        $notificationMessage = "phone Number Update SuccessFully ";
        return response()->json([
            'message' => $notificationMessage,
            'user'   => new UserResource($user)
        ]);
    }
    public function UpdateEmail(UpdateEmailRequest $request)
    {
        $user = Auth::user();
        $user->email = $request->input('email');
        $user->save();
        $notificationMessage = "Email change SuccessFully ";
        return response()->json([
            'message' => $notificationMessage,
            'user'   => new UserResource($user)
        ]);
    }
    public function UpdatePassword(UpdatePasswordRequest $request)
    {
        $user = Auth::user();
        if (!Hash::check($request->input('password'), $user->password)) {
            $notificationMessage = "Current Password incorrect";
            return response()->json([
                'message' => $notificationMessage
            ]);
        }
        // Update the password
        $user->password = Hash::make($request->input('new_password'));
        $user->save();
        $notificationMessage = "Current Password SuccessFully Change";
        return response()->json([
            'message' => $notificationMessage,
            'user'   => new UserResource($user)
        ]);
    }
    public function index()
    {
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('wallet','transactions')
            ->first();
        return response()->json([
            'users' => $users,
        ]);
    }
    public function ticket(Request $request)
    {
        dd($request->all());
    }
    public function dashboard()
    {
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
            ->withCount([
                'transactions as Electricitytransactionscount' => function ($query) {
                    $query->whereHas('invoice', function ($subQuery) {
                        $subQuery->where('product_category', 'Electricity Bill');
                    });
                },
                'transactions as TopUptransactionscount' => function ($query) {
                    $query->whereHas('invoice', function ($subQuery) {
                        $subQuery->where('product_category', 'Mobile TopUp');
                    });
                },
            ])
            ->withSum('transactions', 'transfer_fee') // Calculate the sum of transfer_fee
            ->first();
        $daySums = []; // Initialize an array to store the sums for each day and product category
        $currentDate = Carbon::now()->format('Y-m-d H:i:s');
        $startDate = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');
        $userId = auth()->user()->id;
        $weeklyTransactions = Transaction::where('user_id', $userId)
            ->whereBetween('created_at', [$startDate, $currentDate])
            ->get()->sortByDesc('created_at');;
        $currentDate = Carbon::now();
        // weekly record
        for ($i = 0; $i < 31; $i++) {
            $day = $currentDate->format('Y-m-d');
            // Filter transactions for the current day
            $dailyTransactions = $weeklyTransactions->filter(function ($transaction) use ($day) {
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
        return response()->json([
            'users' => $users,
            'daySums' => $daySums
        ]);
    }
    public function transactions()
    {
        $countryData = new DingConnectController();
        $countryData = $countryData->getcountry();
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('wallet','transactions')
            ->first();
        return response()->json([
            'countryData' => $countryData,
            'users' => $users,
        ]);
    }
    public function transferTopUp(Request $request)
    {
        $validatedData = $request->validate([
            'phone_number' => 'required|numeric|regex:/^\d{10,15}$/',
            'product_sku' => 'required',
            'network_name' => 'required',
            'transfer_amount' => 'required',
            'country_name' => 'required',
            'transfer_amount' => 'required|numeric',

        ]);
        $attributes = $request->all();
        $userId = auth()->user()->id;
        $authUser = User::where('id',auth()->user()->added_by_id)->with('roles','wallet')->first();
        if ($authUser->hasRole('Admin'))
        {


            $attributes['user_id'] = $userId;
            $productSku = $request->input('product_sku');
            $transferAmountini = $request->input('transfer_amount');
            $commissionPercentage = auth()->user()->commission_percentage;
            $transferAmount = 1 + ($commissionPercentage / 100);
            $transferAmount = $transferAmountini / $transferAmount;
            $sendCurrencyIos = $request->input('send_currency_ios');
            $phoneNumber = $request->input('phone_number');
            $wallet = Wallet::where('user_id', $userId)->first();

            if ($wallet && $authUser->wallet ) {
                if ($wallet->balance === null && $authUser->wallet->balance === null) {
                    $wallet->balance = 0;
                    $authUser->wallet->balance = 0;

                    $notificationMessage = "Balace is zero.";
                }
                else if ($transferAmount > $wallet->balance ) {
                    $notificationMessage = "Transaction not allowed: Insufficient balance.";
                }
                else if ($transferAmount > $authUser->wallet->balance ) {
                    $notificationMessage = "Transaction not allowed: Insufficient balance.";

                }
                else {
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
                        $wallet->balance -= $transferAmountini;
                        $wallet->save();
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
                            'transfer_amount' => $transferAmountini,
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
                        $authUser->wallet->balance =$authUser->wallet->balance -  $transferAmountini;
                        $authUser->wallet->save();
                        return response()->json([
                        'invoiceData' => $invoiceData,
                    ]);
                    } else {
                        $errorMessage = "HTTP Request Failed with status code: " . $response->status();
                        $notificationMessage = $errorMessage;
                    }
                }
            } else {
                $notificationMessage = "wallet doesn't exist";
            }
        }
        else
        {

            $attributes['user_id'] = $userId;
            $productSku = $request->input('product_sku');
            $transferAmountini = $request->input('transfer_amount');
            $commissionPercentage = auth()->user()->commission_percentage;
            $transferAmount = 1 + ($commissionPercentage / 100);
            $transferAmount = $transferAmountini / $transferAmount;
            $sendCurrencyIos = $request->input('send_currency_ios');
            $phoneNumber = $request->input('phone_number');
            $wallet = Wallet::where('user_id', $userId)->first();
            if ($wallet) {
                if ($wallet->balance === null) {
                    $wallet->balance = 0;
                    $notificationMessage = "Balace is zero.";
                }
                else if ($transferAmount > $wallet->balance) {
                    $notificationMessage = "Transaction not allowed: Insufficient balance.";
                } else {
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
                        $wallet->balance -= $transferAmountini;
                        $wallet->save();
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
                            'transfer_amount' => $transferAmountini,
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
            } else {
                $notificationMessage = "wallet doesn't exist";
            }

        }
        return response()->json(['message' => $notificationMessage,]);
    }
    public function utilityBillTransaction(Request $request)
    {
        $attributes = $request->all();
        $userId = Auth::user()->id;
        $attributes['user_id'] = $userId;
        $sendCurrencyIos = $request->input('send_currency_ios');
        $productSku = $request->input('product_sku');
        $meterName = $request->input('meter_name');
        $meterId = Auth::user()->id;
        $transferAmountini = $request->input('transfer_amount');
        $commissionPercentage = auth()->user()->commission_percentage;
        $transferAmount = 1 + ($commissionPercentage / 100);
        $transferAmount = $transferAmountini / $transferAmount ;
        $phoneNumber = $request->input('phone_number');
        $wallet = Wallet::where('user_id', $userId)->first();
        if ($wallet) {
            if ($wallet->balance === null) {
                $wallet->balance = 0;
                $notificationMessage = "Balace is zero.";
            }
            else if ($transferAmount > $wallet->balance) {
                $notificationMessage = "Transaction not allowed: Insufficient balance.";
            } else {
                $apiUrlBase = 'https://api.dingconnect.com/api/V1/SendTransfer';
                $apiUrl = $apiUrlBase;
                $headers = [
                    'Content-Type' => 'application/json',
                    'api_key' => '6SWaM9D13ZB5k0iwOwvqtk',
                ];
                $data = [
                    'SkuCode' => $productSku,
                    'SendValue' => (double) $transferAmount,
                    'SendCurrencyIso' => $sendCurrencyIos,
                    'AccountNumber' => $phoneNumber,
                    'DistributorRef' => (string) rand(100, 100000),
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
                    $wallet->balance -= $transferAmountini;
                    $wallet->save();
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
                        'transfer_amount' => $transferAmountini,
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
                }else
                {
                    $errorMessage = "HTTP Request Failed with status code: " . $response->status();
                    return response()->json([
                        'message' => $errorMessage,
                    ]);
                }
            }
        } else {
            $notificationMessage = "wallet doesn't exist";
        }
        return response()->json([
            'message' => $notificationMessage,
        ]);
    }
    public function transferBalce()
    {
        $userId = auth()->user()->id;
        $usersWithTransactions = User::where('id', $userId)
            ->with('transactions') // Load the transactions relationship
            ->first();
        if ($usersWithTransactions) {
            // Access the user's name
            $userName = $usersWithTransactions->name;

            // Access the user's transactions
            $transactions = $usersWithTransactions->transactions;

            // Loop through the transactions
            foreach ($transactions as $transaction) {
                // Access transaction properties
                $transactionAmount = $transaction->phone_number;
                $transactionDescription = $transaction->country_name;
                $transactionDescription = $transaction->product_sku;
                $transactionDescription = $transaction->transfer_amount;
                $transactionDescription = $transaction->transfer_fee;
                $transactionDescription = $transaction->created_at;
                $transactionDescription = $transaction->updated_at;
            }
        }
    }
    public function transferHistory()
    {
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('transactions.invoice')
            ->first();
        return response()->json([
            'users' => $users,
        ]);

    }
    public function DeleteTransaction($id)
    {
        $invoice = Invoice::where('transaction_id',$id)->first();
        $invoice->delete();
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        $notificationMessage = "Transaction Deleted Successfully";
        return response()->json([
            'message' => $notificationMessage,
        ]);
    }
    public function ViewTransaction($id)
    {
//       $transactionId = Crypt::decrypt($id);
        $invoiceData = Invoice::where('transaction_id',$id)->first();
        return response()->json([
            'invoiceData' => $invoiceData,
        ]);
    }
    public function ticketing()
    {
        return view('users.services.ticketing');
    }
    public function hotelbooking()
    {
        dd('hotelbooking');
    }
    public function utilitybill()
    {
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('wallet','transactions')
            ->first();
        return response()->json([
            'users' => $users,
        ]);
    }
}
