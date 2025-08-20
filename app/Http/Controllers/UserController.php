<?php

namespace App\Http\Controllers;

use App\Models\PurchaseBalance;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Invoice;
use App\Http\Requests\UpdateEmailRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdatePhoneRequest;
use App\Http\Requests\AddAgentReuest;
use App\Http\Requests\UpdateProfilePictureRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;


class UserController extends Controller
{
    public function updateProfilePicture(UpdateProfilePictureRequest $request)
    {
        $user = auth()->user();
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture) {
            $publicPath = public_path('ProfilePicture/');
            $oldProfilePicturePath = $publicPath . basename($user->profile_picture);

            if ($user->profile_picture && file_exists($oldProfilePicturePath)) {
                // Check if the old profile picture exists and unlink it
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

        return redirect()->route('user.profile')->with('notificationMessage', $notificationMessage);

    }
     public function AddSubAgent()
    {
        $user = auth()->user();
        $users = User::where('id', $user->id)
            ->with('wallet', 'transactions')
            ->first();
        return view('users.services.AddSubAgent', compact('users','user'));
    }
    public function StoreSubAgent(AddAgentReuest $request)
    {
        $attribute = $request->all();
        $attribute['password'] = Hash::make($attribute['password']);
        $attribute['type'] = "SubAgent";
        $attribute['added_by_id'] = auth()->user()->id ;
        $attribute['phone_number'] = $request->input('phone_number');
        $attribute['commission_percentage'] = $request->percentage;
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture)
        {
            $publicPath = public_path('ProfilePicture');
            $profilePictureName = time().'.'.$profilePicture->getClientOriginalExtension();
            $profilePicture->move($publicPath, $profilePictureName);
            $attribute['profile_picture'] = $profilePictureName;
        }
        $user = User::create($attribute);
        if ($user) {
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
            ]);
            $notificationMessage = "Sub Agent Added Successfully";
            return redirect()->route('user.dashboard')->with('notificationMessage', $notificationMessage);
        } else {
            // User creation failed, so return to the login page with an error message
            $notificationMessage = "Something Wrong.";
            return back()->with('notificationMessage', $notificationMessage);
        }
    }

    public function UpdatePhoneNumber(UpdatePhoneRequest $request)
    {
        $user = auth()->user();
        $user->phone_number = $request->input('phone_number');
        $user->save();
        $notificationMessage = "phone Number Update SuccessFully ";
        return redirect()->route('user.profile')->with('notificationMessage', $notificationMessage);
    }
    // public function UpdateEmail(UpdateEmailRequest $request)
    // {
    //     $user = auth()->user();
    //     $user->email = $request->input('email');
    //     $user->save();
    //     $notificationMessage = "Email change SuccessFully ";
    //     return redirect()->route('user.profile')->with('notificationMessage', $notificationMessage);
    // }
    public function UpdatePassword(UpdatePasswordRequest $request)
    {
        $user = auth()->user();
        if (!Hash::check($request->input('password'), $user->password)) {
            $notificationMessage = "Current Password incorrect";
            return redirect()->route('user.profile')->with('notificationMessage', $notificationMessage);
        }
        // Update the password
        $user->password = Hash::make($request->input('new_password'));
        $user->save();
        $notificationMessage = "Current Password SuccessFully Change";
        return redirect()->route('user.profile')->with('notificationMessage', $notificationMessage);
    }

    public function index()
    {
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('wallet', 'transactions')
            ->first();
        return view('users.profile.UserProfile', compact('users'));
    }

    public function ticket(Request $request)
    {
        dd($request->all());
    }

    public function dashboard()
    {
        $currentDate = Carbon::now();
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
        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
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
        view('users.body.header', compact('users'));
        return view('users.userdashboard', compact(['users', 'daySums']));
    }

    public function transfer()
    {
        $countryData = new DingConnectController();
        $countryData = $countryData->getcountry();
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('wallet', 'transactions')
            ->first();
        view('users.body.header', compact('users'));
        return view('users.services.transfer', compact(['countryData', 'users']));
    }

    public function transaction(Request $request)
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
                        return view('invoices.invoice', compact('data', 'invoiceData'));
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
                        return view('invoices.invoice', compact('data', 'invoiceData'));
                    } else {
                        $errorMessage = "HTTP Request Failed with status code: " . $response->status();
                        $notificationMessage = $errorMessage;
                    }
                }
            } else {
                $notificationMessage = "wallet doesn't exist";
            }

        }
        return redirect()->route('user.transfer')->with('notificationMessage', $notificationMessage);
    }

    public function utilityBillTransaction(Request $request)
    {
        $attributes = $request->all();
        $userId = auth()->user()->id;
        $sendCurrencyIos = $request->input('send_currency_ios');
        $productSku = $request->input('product_sku');
        $meterName = $request->input('meter_name');
        $meterId = $request->input('meter_id');
        $transferAmountini = $request->input('transfer_amount');
        $commissionPercentage = auth()->user()->commission_percentage;
        $transferAmount = 1 + ($commissionPercentage / 100);
        $transferAmount = $transferAmountini / $transferAmount;
        $phoneNumber = $request->input('phone_number');
        $wallet = Wallet::where('user_id', $userId)->first();
        if ($wallet) {
            if ($wallet->balance === null) {
                $wallet->balance = 0;
                $notificationMessage = "Balace is zero.";
            }
            if ($transferAmount > $wallet->balance) {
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
                        'product_category' => "Electricity Bill",
                        'receiving_currency_ios' => $responseData['TransferRecord']['Price']['ReceiveCurrencyIso'],
                        'sending_currency_ios' => $responseData['TransferRecord']['Price']['SendCurrencyIso'],
                        'receive_value' => $responseData['TransferRecord']['Price']['ReceiveValue'],
                    ];
                    $invoiceData = Invoice::create($data);
                    return view('invoices.invoice', compact('data', 'invoiceData'));
                } else {
                    $errorMessage = "HTTP Request Failed with status code: " . $response->status();
                    $notificationMessage = $errorMessage;
                }
            }
        } else {
            $notificationMessage = "wallet doesn't exist";
        }
        return redirect()->route('user.ulilitiesbill')->with('notificationMessage', $notificationMessage);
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
        view('users.body.header', compact('users'));
        return view('users.services.transaction', compact(['users']));
    }

    public function DeleteTransaction($id)
    {
        $invoice = Invoice::where('transaction_id', $id)->first();
        $invoice->delete();
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        $notificationMessage = "Transaction Deleted Successfully";
        return redirect()->route('user.transfer.history')->with('notificationMessage', $notificationMessage);
    }

    public function ViewTransaction($id)
    {
        $transactionId = Crypt::decrypt($id);
        $invoiceData = Invoice::where('transaction_id', $transactionId)->first();
        return view('invoices.invoice', compact('invoiceData'));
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
            ->with('wallet', 'transactions')
            ->first();
        view('users.body.header', compact('users'));
        return view('users.services.utilities', compact(['users']));
    }

    public function BalanceHistory()
    {
        $userId = auth()->user()->id;
        $users = User::where('id', $userId)
            ->with('purchaseBalance')
            ->first();
        view('users.body.header', compact('users'));
        return view('users.history', compact('users'));
    }
}
