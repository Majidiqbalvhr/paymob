<?php

namespace App\Http\Controllers\PaymentGateway;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BalanaceController;
use App\Models\Paypal;
use App\Http\Controllers\Controller;
use App\Models\PurchaseBalance;
use Illuminate\Http\Request;
use Omnipay\Omnipay;
use Illuminate\Support\Facades\Session;

class PaypalController extends Controller
{
    private $gateway;

    public function __construct() {
        // $this->gateway = Omnipay::create('PayPal_Rest');
        // $this->gateway->setClientId(env('PAYPAL_CLIENT_ID'));
        // $this->gateway->setSecret(env('PAYPAL_CLIENT_SECRET'));
        // $this->gateway->setTestMode(true);

        $this->gateway = Omnipay::create('PayPal_Rest');
        $this->gateway->setClientId(env('PAYPAL_CLIENT_ID'));
        $this->gateway->setSecret(env('PAYPAL_CLIENT_SECRET'));
        $accessToken = $this->gateway->createToken()->send();
        $this->gateway->setToken($accessToken);
    }
    public function index(){
        return view('paypal');
    }

    public function pay(Request $request)
    {

        try {
            if (isset($request->transarr))
            {
                Session::put('transarr', $request->transarr);
                Session::put('amount', $request->amount);
                Session::put('amountArray', $request->amountArray);
            }
            $response = $this->gateway->purchase(array(
                'amount' => $request->amount,
                'currency' => env('PAYPAL_CURRENCY'),
                'returnUrl' => url('success'),
                'cancelUrl' => url('error')
            ))->send();
            if ($response->isRedirect()) {
                $response->redirect();
            }
            else{
                $notificationMessage = $response->getMessage();
                return redirect()->route('user.dashboard')->with('notificationMessage', $notificationMessage);
            }

        } catch (\Throwable $th) {
            $notificationMessage = $th->getMessage();
            return redirect()->route('user.dashboard')->with('notificationMessage', $notificationMessage);
        }
    }

    public function success(Request $request)
    {
        if ($request->input('paymentId') && $request->input('PayerID')) {
            $transaction = $this->gateway->completePurchase(array(
                'payer_id' => $request->input('PayerID'),
                'transactionReference' => $request->input('paymentId')
            ));

            $response = $transaction->send();

            if ($response->isSuccessful()) {
                $selectedIDsString = session('transarr');
                $selectedAmount = session('amount');
                $amountArray = session('amountArray');
                if ($selectedIDsString !== null && $selectedAmount > 0) {
                    $selectedIDs = explode(',', $selectedIDsString[0]);
                    $selectedAmount = explode(',', $amountArray[0]);
                    $balanceController =new BalanaceController();
                    $balanceController->paypalUpdatedBalance($selectedAmount,$selectedIDs);
                    // Clear specific session data
                    session()->forget('transarr');
                    session()->forget('amount');
                    session()->forget('amountArray');
                    $notificationMessage = "payment Successfully Transfer";
                    return redirect()->route('user.dashboard')->with('notificationMessage', $notificationMessage);
                }
                else
                {
                    $arr = $response->getData();
                    $requestPayload = request();
                    $requestPayload->merge([
                        'user_id' => auth()->id(),
                        'balance' => $arr['transactions'][0]['amount']['total'],
                        'selected_status' => 'complete',
                        'purchase_type' => 'Paypal',
                    ]);
                    $addMoney = new AdminController();
                    $addMoney->AddMoney($requestPayload);
                    $payment = new Paypal();
                    $payment->payment_id = $arr['id'];
                    $payment->payer_id = $arr['payer']['payer_info']['payer_id'];
                    $payment->payer_email = $arr['payer']['payer_info']['email'];
                    $payment->amount = $arr['transactions'][0]['amount']['total'];
                    $payment->currency = env('PAYPAL_CURRENCY');
                    $payment->payment_status = $arr['state'];
                    $payment->user_id = auth()->id();
                    $payment->save();
                    $notificationMessage = "payment Successfully Transfer";
                    return redirect()->route('user.dashboard')->with('notificationMessage', $notificationMessage);
                }
            }
            else{
                $notificationMessage = $response->getMessage();
                return redirect()->route('user.dashboard')->with('notificationMessage', $notificationMessage);
            }
        }
        else{
            return redirect()->route('user.dashboard')->with('notificationMessage', 'Payment declined!!');
        }
    }

    public function error()
    {
        return redirect()->route('user.dashboard')->with('notificationMessage', 'User declined the payment!');
    }
}
