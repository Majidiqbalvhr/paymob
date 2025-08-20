<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\PurchaseBalance;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Sail\Console\PublishCommand;
use function Brick\Math\sum;
use function Illuminate\Session\userId;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Facades\Session;
use App\Jobs\GeneratePDF;
use Carbon\Carbon;


class AdminController extends Controller
{
      public function AdminDashboard()
    {
        $Authuser = User::where('id', auth()->id())->with('roles.permissions')->first();
        if ($Authuser && $Authuser->hasRole('SuperAdmin'))
        {
            $users = User::where('added_by_id',$Authuser->id)->with('roles','wallet', 'transactions.invoice', 'purchaseBalance.payment')->whereHas('roles', function($query) {
                $query->where('name', '=', 'Admin');
            })->orderByDesc('id')->get();
            return view('admin.admindashboard.admin_index',compact('users','Authuser'));

        }
        else
        {
            return back()->with('error', 'You have not permission to view this page ');
        }

    }
    public function viewAdminAgentsInfo($id)
    {
        $id = Crypt::decrypt($id);
        $user = User::find($id);
        $Authuser = User::where('id', auth()->id())->with('roles.permissions')->first();
        if ($Authuser && $Authuser->hasRole('SuperAdmin'))
        {
            $users = User::where('added_by_id',$id)->with('roles','wallet', 'transactions.invoice', 'purchaseBalance.payment')->whereHas('roles', function($query) {
                $query->where('name', '=', 'Agent');
            })->orderByDesc('id')->get();
            return view('admin.admindashboard.AdminAgentInfo',compact('users','Authuser','user'));
        }
        else
        {
            return back()->with('error', 'You have not permission to view this page ');
        }
    }
    public function adminAgentDashboard()
    {
        $Authuser = User::where('id', auth()->id())->with('roles.permissions')->first();
        $hasPermission = false;

        foreach ($Authuser->roles as $role) {
            if ($role->permissions->contains('name', 'Add Admin')) {
                $hasPermission = true;
                break;
            }
        }
        if ($Authuser && $Authuser->hasRole('SuperAdmin'))
        {
            $users = User::with('roles','wallet', 'transactions.invoice', 'purchaseBalance.payment')->whereHas('roles', function($query) {
                $query->where('name', '!=', 'SuperAdmin');
            })->orderByDesc('id')->get();
            return view('admin.agents.agentsDashboard', compact(['Authuser','users','hasPermission']));
        }
        else
        {
            $users = User::where('added_by_id', $Authuser->id)
                ->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
                ->orderByDesc('id')
                ->get();

            return view('admin.agents.agentsDashboard', compact(['Authuser','users','hasPermission']));
        }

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
                        'Name' => $meterName,
                        'Value' => $meterId,
                    ],
                ],
                'ValidateOnly' => false,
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
                return view('invoices.invoice', compact('data', 'invoiceData'));
            } else {
                $notificationMessage = "HTTP Requed faild";
            }
            return redirect()->route('admin.ulilitiesbill')->with('notificationMessage', $notificationMessage);
        }
    }
    public function AdminCashfalow($startDate = null, $endDate = null)
    {

        $query = User::where('added_by_id', auth()->id())
            ->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
            ->withCount('transactions');



        if ($startDate && $endDate) {
            $query->whereHas('purchaseBalance', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            });
        }

        $users = $query->get();
        $monthlyTotals = [];
        foreach ($users as $user) {
            foreach ($user->purchaseBalance as $transaction) {
                $date = $transaction->created_at;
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
    public function AdmintopProduct($startDate = null, $endDate = null)
    {
        $userIds = User::where('added_by_id', auth()->id())->pluck('id');
        $transIds = Transaction::whereIn('user_id', $userIds)->pluck('id');
        $query = Invoice::whereIn('transaction_id',$transIds)->select('network_name', DB::raw('COUNT(*) as count'))
            ->groupBy('network_name')
            ->havingRaw('count > 0')
            ->orderByDesc('count')
            ->limit(5);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $topNetworks = $query->get();
        return $topNetworks;
    }

    public function index()
    {
        $user = User::where('id', auth()->id())->with('roles')->first();
        if ($user && $user->hasRole('SuperAdmin'))
        {
            $users = User::where('type', "SubAgent")->orwhere('type','Agent')
                ->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
                ->withCount('transactions')
                ->get();
            $userIds = User::where('added_by_id', auth()->id())->pluck('id');
            $monthlyTotals = $this->Cashfalow();
            $topNetworks = $this->topProduct();
            $daySums = $this->utilityTopUp();
            $data = $this->getBalance();

//            $outstandingBalance = Payment::sum('remaining_amount');

            $outstandingBalance = 0;
            $totalOutStandingBalance = PurchaseBalance::whereIn('user_id', $userIds)
                ->with('payment')
                ->get();
            foreach ($totalOutStandingBalance as $bal) {
                $outstandingBalance += $bal->payment->remaining_amount;
            }
            $userIds = User::whereIn('type', ['SubAgent', 'Agent', 'Admin'])->pluck('id');
            $totalTransaction = Transaction::whereIn('user_id', $userIds)->count();
            $transactions = Transaction::whereIn('user_id', $userIds)->with('invoice')->latest()->take(5)->get();
            // sum of the transfer_amount from transaction table
            $totalTransactionAmount = Transaction::whereIn('user_id', $userIds)->sum('transfer_amount');
            // average of the commission of all agent comission_percentage from user
            $averageCommission = User::avg('commission_percentage');
            //now find profit
            $profit = $totalTransactionAmount * $averageCommission / 100;
            return view('admin.index', compact(['user','users', 'data', 'outstandingBalance', 'totalTransaction', 'topNetworks', 'monthlyTotals', 'daySums', 'transactions', 'profit', 'totalTransactionAmount']));
        }
        else
        {
            $users = User::where('added_by_id', auth()->id())
                ->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
                ->withCount('transactions')
                ->get();
            $userIds = User::where('added_by_id', auth()->id())->pluck('id');


            $monthlyTotals = $this->AdminCashfalow();
            $topNetworks = $this->AdmintopProduct();
            $daySums = $this->AdminutilityTopUp();
            $data = $this->AdmingetBalance();
            $outstandingBalance = 0;
            $totalOutStandingBalance = PurchaseBalance::whereIn('user_id', $userIds)
                ->with('payment')
                ->get();
            foreach ($totalOutStandingBalance as $bal) {
                $outstandingBalance += $bal->payment->remaining_amount;
            }
            $totalTransaction = Transaction::whereIn('user_id', $userIds)->count();
            $transactions = Transaction::whereIn('user_id', $userIds)->with('invoice')->latest()->take(5)->get();
            // sum of the transfer_amount from transaction table
            $totalTransactionAmount = Transaction::whereIn('user_id', $userIds)->sum('transfer_amount');
            // average of the commission of all agent comission_percentage from user
            $averageCommission = User::avg('commission_percentage');
            //now find profit
            $profit = $totalTransactionAmount * $averageCommission / 100;
            return view('admin.index', compact(['user','users', 'data', 'outstandingBalance', 'totalTransaction', 'topNetworks', 'monthlyTotals', 'daySums', 'transactions', 'profit', 'totalTransactionAmount']));
        }

    }

    public function Cashfalow($startDate = null, $endDate = null)
    {
        $query = User::with('wallet', 'transactions.invoice', 'purchaseBalance.payment')->whereHas('roles', function($query) {
            $query->where('name', '!=', 'SuperAdmin');
        })->withCount('transactions');
        if ($startDate && $endDate) {
            $query->whereHas('purchaseBalance', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            });
        }

        $users = $query->get();
        $monthlyTotals = [];
        foreach ($users as $user) {
            foreach ($user->purchaseBalance as $transaction) {
                $date = $transaction->created_at;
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

    public function topProduct($startDate = null, $endDate = null)
    {
        $query = Invoice::select('network_name', DB::raw('COUNT(*) as count'))
            ->groupBy('network_name')
            ->havingRaw('count > 0')
            ->orderByDesc('count')
            ->limit(5);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $topNetworks = $query->get();
        return $topNetworks;
    }

    public function utilityTopUp($startDate = null, $endDate = null)
    {
        $daySums = []; // Initialize an array to store the sums for each day and product category

        // If no dates are provided, default to the last 30 days
        if (!$startDate && !$endDate) {
            $currentDate = Carbon::now()->format('Y-m-d H:i:s');
            $startDate = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');
            $MonthlyTransactions = Transaction::whereBetween('created_at', [$startDate, $currentDate])
                ->get();
        } else {
            $MonthlyTransactions = Transaction::whereBetween('created_at', [$startDate, $endDate])
                ->get();
        }
        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $currentDate = Carbon::parse($endDate);

        // Calculate the difference in days between start and end dates
        $daysDifference = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));

        // Loop through the days
        for ($i = 0; $i <= $daysDifference; $i++) {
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
    public function AdminutilityTopUp($startDate = null, $endDate = null)
    {
        $daySums = [];
        $userIds = User::where('added_by_id', auth()->id())->pluck('id');
        $transIds = Transaction::whereIn('user_id', $userIds)->pluck('id');
        if (!$startDate && !$endDate) {
            $currentDate = Carbon::now()->format('Y-m-d H:i:s');
            $startDate = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');
            $MonthlyTransactions = Transaction::whereIn('id', $transIds)->whereBetween('created_at', [$startDate, $currentDate])
                ->get();
        } else {
            $MonthlyTransactions = Transaction::whereIn('id', $transIds)->whereBetween('created_at', [$startDate, $endDate])
                ->get();

        }
        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $currentDate = Carbon::parse($endDate);

        // Calculate the difference in days between start and end dates
        $daysDifference = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));

        // Loop through the days
        for ($i = 0; $i <= $daysDifference; $i++) {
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
        $authUser = User::where('id',auth()->id())->with('roles','wallet')->first();
        $wallet = new Wallet();

        if ($authUser->hasRole('Agent'))
        {
            $authUser->wallet->save();
            $wallet = $wallet->where('user_id', $request->user_id)->first();
            $wallet->balance = isset($wallet->balance) ? $wallet->balance + $request->balance : $request->balance;
            $wallet->updated_at = date('Y-m-d H:i:s');
            $wallet->save();
        }

        else if ($authUser->hasRole('Admin'))
        {
//            if ($authUser->wallet->balance > 0 && $authUser->wallet->balance > $request->balance)
//            {
//                $authUser->wallet->balance = $authUser->wallet->balance - $request->balance ;
                $authUser->wallet->save();
                $user = User::find($request->input('user_id'));
                $user->commission_percentage = $request->commission_percentage ?? $user->commission_percentage;
                $user->save();
                $wallet = $wallet->where('user_id', $request->user_id)->first();
                $wallet->balance = isset($wallet->balance) ? $wallet->balance + $request->balance : $request->balance;
                $wallet->updated_at = date('Y-m-d H:i:s');
                $wallet->save();
//            }else
//            {
//                $notification = array(
//                    'message' => 'Insufficient Balance ',
//                    'alert-type' => 'error',
//                );
//                return back()->with($notification);
//
//            }
        }
        else
        {
            $user = User::find($request->input('user_id'));
            $user->commission_percentage = $request->commission_percentage ?? $user->commission_percentage;
            $user->save();
            $wallet = $wallet->where('user_id', $request->user_id)->first();
            $wallet->balance = isset($wallet->balance) ? $wallet->balance + $request->balance : $request->balance;
            $wallet->updated_at = date('Y-m-d H:i:s');
            $wallet->save();
        }

        $purchaseBalance = new PurchaseBalance();
        $purchaseBalance->purchase_amount = $request->balance;
        $purchaseBalance->purchase_reference = (string)rand(100, 100000);
        $purchaseBalance->total = $request->balance;
        $purchaseBalance->user_id = $request->input('user_id');
        $purchaseBalance->purchase_type = isset($request->purchase_type) ? $request->purchase_type : "Direct";
        $purchaseBalance->save();
        $payment = new Payment();
        if ($request->selected_status === "complete") {
            $payment->receive_amount = $request->balance;
            $payment->remaining_amount = 0;
            $payment->status = $request->selected_status;
            $payment->purchase_id = $purchaseBalance->id;
            $payment->save();
        }
        if ($request->selected_status === "partial") {
            $payment->receive_amount = $request->receive_balance;
            $payment->remaining_amount = $request->balance - $request->receive_balance;
            $payment->status = $request->selected_status;
            $payment->purchase_id = $purchaseBalance->id;
            $payment->save();
        }
        if ($request->selected_status === "pending") {
            $payment->receive_amount = $request->receive_balance;
            $payment->remaining_amount = $request->balance;
            $payment->status = $request->selected_status;
            $payment->purchase_id = $purchaseBalance->id;
            $payment->save();
        }
        $notification = array(
            'message' => 'Money Added Successfull',
            'alert-type' => 'success',
        );
        if ($authUser->hasRole('Agent'))
        {
            return true;
        }
        else
        {
            return redirect()->route('admin.dashboard')->with($notification);

        }
    } // End Method


    public function EditProfile($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $user = User::where('id',auth()->id())->with('roles')->first();

        $userData = User::where('id', $id)
            ->with('wallet')
            ->first();
        return view('admin.admin_profile_edit', compact('userData','user'));
    }

    public function EditAgentProfile($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $userData = User::where('id', $id)
            ->with('wallet')
            ->first();
        return view('admin.agent_profile_edit', compact('userData'));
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
            if ($user->roles) {
                $user->roles()->detach();
            }
            if ($wallet) {
                $wallet->delete();
            }
            if ($user->roles) {
                $user->roles();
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
        return redirect()->route('admin.dashboard')->with($notification);
    }

    public function AddProfile(Request $request)
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'phone_number' => ['required', 'string', 'max:255', 'unique:' . User::class], // Remove 'phone_number' rule
            'password' => ['required', 'confirmed'],
        ]);
        if (!isset($request->commission_percentage)) {
            $request->merge(['commission_percentage' =>  auth()->user()->commission_percentage]);
        }
        $user = User::create([
            'name' => $request->name,
            'type' => "Agent",
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'commission_percentage' => $request->commission_percentage,
            'password' => Hash::make($request->password),
            'added_by_id' => auth()->user()->id,
            'can_add_subagent' => $request->status,
        ]);
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'balance' => 0,
        ]);
        $user_role = User::where('id',auth()->id())->with('roles')->first();
        if ($user_role->hasRole('SuperAdmin'))
        {
            $userRole = Role::find($request->User_type);
            $user->roles()->attach($userRole);
        }
        else
        {
            $userRole = Role::where('name','Agent')->first();
            $user->roles()->attach($userRole);
        }
        $notification = array(
            'message' => 'Agent create successfully',
            'alert-type' => 'success',
        );
        return redirect()->route('admin.dashboard')->with($notification);
    }

    public function profile()
    {
        $id = Auth::user()->id;
        $adminData = User::find($id);
        return view('admin.admin_profile_view', compact('adminData'));
    }

    public function transferHistory()
    {
        $user = User::where('id',auth()->id())->with('roles')->first();
        if ($user->hasRole('SuperAdmin'))
        {
            $users = User::with('transactions.invoice')->whereHas('roles', function($query) {
                $query->where('name', '!=', 'SuperAdmin');
            })->orderByDesc('id')
                ->get();
            return view('admin.services.transferhistory', compact('users'));
        }
        else
        {
            $users = User::where('added_by_id',auth()->id())->with('transactions.invoice')->get();
            return view('admin.services.transferhistory', compact('users'));
        }

    }

    public function deleteTransaction($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $invoice = Invoice::where('transaction_id', $id)->first();
        $invoice->delete();
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        $notificationMessage = "Transaction Deleted Successfully";
        return redirect()->route('admin.transferHistory')->with('notificationMessage', $notificationMessage);
    }

    public function transaction(Request $request)
    {
        $validatedData = $request->validate([
            'phone_number' => 'required|numeric|regex:/^\d{10,15}$/',
            'product_sku' => 'required',
            'network_name' => 'required',
            'transfer_amount' => 'required|numeric',
            'country_name' => 'required',
        ]);
        $attributes = $request->all();
        $userId = auth()->user()->id;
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
                'ValidateOnly' => false,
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
        } else {
            $notificationMessage = "Transaction not allowed: Insufficient balance.";
        }
        return redirect()->route('admin.transfer')->with('notificationMessage', $notificationMessage);
    }

    public function transfer()
    {
        $countryData = new DingConnectController();
        $countryData = $countryData->getcountry();
        $users = auth()->user();
        return view('admin.services.transfer', compact(['countryData', 'users']));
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
    public static function AdmingetBalance()
    {
        $data = Wallet::where('user_id',auth()->id())->first();
        return $data;
    }

    public function ViewTransaction($id)
    {
        $transactionId = Crypt::decrypt($id);
        $invoiceData = Invoice::where('transaction_id', $transactionId)->first();
        return view('invoices.invoice', compact('invoiceData'));
    }

    public function filterByMonth(Request $request)
    {
        $selectedValue = $request->query('months');
        $todayStart = Carbon::now()->startOfDay();
        $todayEnd = Carbon::now()->endOfDay();
        $yesterdayStart = Carbon::now()->subDay()->startOfDay();
        $yesterdayEnd = Carbon::now()->subDay()->endOfDay();
        $firstDayCurrentMonth = Carbon::now()->startOfMonth();
        $lastDayLastMonth = Carbon::now()->subMonth()->endOfMonth();
        $firstDayLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $firstDayLast3Months = Carbon::now()->subMonths(3)->startOfMonth();

        if ($selectedValue === 'today') {
            $startDate = $todayStart;
            $endDate = $todayEnd;
        } elseif ($selectedValue === 'yesterday') {
            $startDate = $yesterdayStart;
            $endDate = $yesterdayEnd;
        } elseif ($selectedValue === 'current_month') {
            $startDate = $firstDayCurrentMonth;
            $endDate = $todayEnd;
        } elseif ($selectedValue === 'last_month') {
            $startDate = $firstDayLastMonth;
            $endDate = $lastDayLastMonth;
        } elseif ($selectedValue === 'last_3_month') {
            $startDate = $firstDayLast3Months;
            $endDate = $todayEnd;
        }

        $users = User::where('type', 'Agent')->orwhere('type','SubAgent')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('wallet', 'transactions.invoice', 'purchaseBalance.payment')
            ->withCount(['transactions' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->count();
        $monthlyTotals = $this->Cashfalow($startDate, $endDate);
        $topNetworks = $this->topProduct($startDate, $endDate);
        $daySums = $this->utilityTopUp($startDate, $endDate);
        $data = AdminController::getBalance();
        $outstandingBalance = Payment::whereBetween('created_at', [$startDate, $endDate])->sum('remaining_amount');
        $userIds = User::whereIn('type', ['SubAgent', 'Agent', 'Admin'])->pluck('id');
        $totalTransaction = Transaction::whereIn('user_id', $userIds)->whereBetween('created_at', [$startDate, $endDate])->count();
        $transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])->whereIn('user_id', $userIds)->with('invoice')->latest()->take(5)->get();
        $totalTransactionAmount = Transaction::whereIn('user_id', $userIds)->whereBetween('created_at', [$startDate, $endDate])->sum('transfer_amount');
        $averageCommission = User::avg('commission_percentage');
        $profit = round($totalTransactionAmount * $averageCommission / 100, 2);

        return response()->json([
            'users' => $users,
            'outstandingBalance' => round($outstandingBalance, 2),
            'totalTransaction' => round($totalTransaction, 2),
            'transactions' => $transactions,
            'totalTransactionAmount' => round($totalTransactionAmount, 2),
            'profit' => $profit,
            'topNetworks' => $topNetworks,
            'monthlyTotals' => $monthlyTotals,
            'daySums' => $daySums,
            'data' => $data,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function UpdateAgentProfile(Request $request)
    {
        // validation
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
        ]);
        $id = $request->input('user_id');
        $user = User::find($id);
        if (!isset($request->status)) {
            $request->merge(['status' => "false"]);
        }

        // Update agent profile
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        $user->shop_company_name = $request->shop_company_name;
        $user->shop_company_address = $request->shop_company_address;
        $user->codice_fiscal = $request->codice_fiscal;
        $user->piva_number = $request->piva_number;
        $user->pec_id = $request->pec_id;
        $user->codice_univoco = $request->codice_univoco;
        $user->can_add_subagent	 = $request->status;


        $user->save();
        return redirect()->route('admin.agent.dashboard')->with('success', $user->name . ' Profile updated successfully');
    }

    public function report()
    {
        $user = User::where('id',auth()->id())->with('roles')->first();
        if ($user->hasRole('SuperAdmin'))
        {
            $agents = User::with('roles')->whereHas('roles', function($query) {
                $query->where('name', '!=', 'SuperAdmin');
            })->get();
            return view('admin.report',compact('agents','user'));
        }
        else
        {
            $agents = User::where('added_by_id',auth()->id())->get();
            return view('admin.report',compact('agents','user'));
        }

    }

    public function getReport(Request $request)
    {
        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        // Check if the validation fails
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $reportType = $request->report_type;
        $agentId = $request->agent_id;
        $startDate = \Carbon\Carbon::parse($request->start_date)->startOfDay();
        $endDate = \Carbon\Carbon::parse($request->end_date)->endOfDay();


        // Initialize query variable
        if ($startDate && !$endDate) {
            $endDate = Carbon::now()->toDateString();
        }


        $query = null;

        if ($reportType == 'balance_history') {
            $query = PurchaseBalance::with('payment');
        } elseif ($reportType == 'transfer_history') {
            $query = User::with('transactions.invoice');
        } elseif ($reportType == 'agent_detail') {
            $query = User::where('type', 'Agent');
        }
        $query = User::where('added_by_id',auth()->id())->with(['transactions' => function ($query) use ($startDate, $endDate) {
            // Apply date filters to the transactions
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            // Load invoice details for the transactions
            $query->with('invoice');
        }]);

        if ($agentId) {
            $query->where('id', $agentId);
        }
        $data = $query->get();
        $totalTransferAmount = 0;
        foreach ($data as $user)
        {
            foreach($user->transactions as $transaction)
            {
                $totalTransferAmount += $transaction->transfer_amount; // Add transfer amount to total
            }
        }

        $totalTransAmount = 0;
        $viewName = '';
        $viewName = 'admin.report.transfer_history';
        // Determine the appropriate view based on report type
//        $viewName = '';
//        switch ($reportType) {
//            case 'balance_history':
//                $viewName = 'admin.report.balance_history';
//                break;
//            case 'transfer_history':
//                $viewName = 'admin.report.transfer_history';
//                break;
//            case 'agent_detail':
//                $viewName = 'admin.report.agent_detail';
//                break;
//            default:
//                // Handle invalid report type
//                break;
//        }
        $html = view($viewName, compact('data'))->render();
        if ($user->roles[0]->name === "SuperAdmin")
        {
            $agents = User::with('roles')->whereHas('roles', function($query) {
                $query->where('name', '!=', 'SuperAdmin');
            })->get();
            return view('admin.report', compact('html', 'reportType', 'agentId', 'startDate', 'endDate','data','totalTransferAmount','agents','user'));
        }
        else
        {
            $agents = User::where('added_by_id',auth()->id())->get();
            return view('admin.report', compact('html', 'reportType', 'agentId', 'startDate', 'endDate','data','totalTransferAmount','agents','user'));
        }
    }

//    public function getReport(Request $request)
//    {
//        // Validate the incoming request
//        $validator = Validator::make($request->all(), [
//            'report_type' => 'required',
//        ]);
//
//        // Check if the validation fails
//        if ($validator->fails()) {
//            return redirect()->back()->withErrors($validator)->withInput();
//        }
//        $reportType = $request->report_type;
//        // Retrieve other form inputs
//        $agentId = $request->agent_id;
//        $startDate = $request->start_date;
//        $endDate = $request->end_date;
//        // Initialize query variable
//        if ($startDate && !$endDate) {
//            $endDate = Carbon::now()->toDateString();
//        }
//
//        $query = null;
//
//        if ($reportType == 'balance_history') {
//            $query = PurchaseBalance::with('payment');
//        } elseif ($reportType == 'transfer_history') {
//            $query = User::with('transactions.invoice');
//        } elseif ($reportType == 'agent_detail') {
//            $query = User::where('type', 'Agent');
//        }
//
//        // Apply date filters
//        if ($startDate && $endDate) {
//            $query->whereBetween('created_at', [$startDate, $endDate]);
//        }
//
//        // Apply agent filter
//        if ($agentId) {
//            $query->where('id', $agentId);
//        }
//        // Get the data based on the query
//        $data = $query->get();
//        // Determine the appropriate view based on report type
//        $viewName = '';
//        switch ($reportType) {
//            case 'balance_history':
//                $viewName = 'admin.report.balance_history';
//                break;
//            case 'transfer_history':
//                $viewName = 'admin.report.transfer_history';
//                break;
//            case 'agent_detail':
//                $viewName = 'admin.report.agent_detail';
//                break;
//            default:
//                // Handle invalid report type
//                break;
//        }
//        // Render the HTML view
//        $html = view($viewName, compact('data'))->render();
//        // Pass the HTML to the main report view
//        return view('admin.report', compact('html', 'reportType', 'agentId', 'startDate', 'endDate'));
//    }

}
