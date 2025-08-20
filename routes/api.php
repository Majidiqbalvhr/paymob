<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\AdminController;
use App\Http\Controllers\API\DingConnectController;
use App\Http\Controllers\API\BalanaceController;
use App\Http\Controllers\API\ContactUsController;
use App\Http\Controllers\API\AuthForgotPasswordController;
use App\Http\Controllers\API\PaymentGateway\PaypalController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/login',[AuthController::class,'Login']);
Route::post('/Registration',[AuthController::class,'Registration']);
// Route::post('/sendResetLink', [AuthForgotPasswordController::class,'sendResetLinkEmail']);
// Route::post('/ResetPasswordGenerate', [AuthForgotPasswordController::class,'ResetPasswordGenerate']);
// Route::post('/ContactUsEmail', [ContactUsController::class,'ContactUs']);


 Route::middleware('auth:api')->group(function(){

    Route::prefix('DingConnect')->group(function () {
        Route::get('/Regions/', [DingConnectController::class,'getregions']);
        Route::get('/Product/', [DingConnectController::class,'getproduct']);
        Route::get('/Provider/', [DingConnectController::class,'getprovider']);
        Route::get('/utility/', [DingConnectController::class,'utility']);
        Route::get('/GetElectricityProvider/', [DingConnectController::class,'getElectricityProvider']);
        Route::post('/Estimate', [DingConnectController::class, 'EstimatePrices']);
    });
    Route::middleware(['checkAgent'])->group(function () {
    Route::prefix('User')->group(function () {
        Route::get('/Dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
        Route::get('/Profile', [UserController::class, 'index'])->name('user.profile');
        // Route::post('/Email', [UserController::class, 'UpdateEmail'])->name('update.email');
        // Route::post('/Password', [UserController::class, 'UpdatePassword'])->name('update.password');
        // Route::post('/PhoneNumber', [UserController::class, 'UpdatePhoneNumber'])->name('update.phoneNumber');
        Route::post('/ProfilePicture', [UserController::class, 'updateProfilePicture'])->name('update.profile.picture');
        Route::post('/UpdateProfile', [UserController::class, 'updateCredentials'])->name('profile.update');

    });
    Route::prefix('services')->group(function () {
        Route::post('/Transfer', [UserController::class, 'transferTopUp'])->name('user.transaction');
        Route::post('/utilityBillTransfer', [UserController::class, 'utilityBillTransaction'])->name('user.transaction.utility');
        Route::get('/Transactions', [UserController::class, 'transactions'])->name('user.transfer');
        Route::get('/TransferHistory', [UserController::class, 'transferHistory'])->name('user.transfer.history');
        // Route::get('Transaction/{id}', [UserController::class,'DeleteTransaction'])->name('delete.transaction');
        Route::get('ViewTransaction/{id}', [UserController::class,'ViewTransaction'])->name('view.transaction');
        Route::get('/UtilityBill', [UserController::class, 'utilitybill'])->name('user.ulilitiesbill');
    });
//     });
//     // Route::prefix('Admin')->group(function () {
        
//     //     Route::get('/Dashboard', [AdminController::class,'index'])->name('admin.dashboard');
//     //     Route::get('edit/profile/{id}', [AdminController::class,'EditProfile'])->name('edit.profile');
//     //     Route::get('delete/profile/{id}', [AdminController::class,'DeleteProfile'])->name('delete.profile');
//     //     Route::get('/Profile', [AdminController::class,'profile'])->name('admin.profile');
//     //     Route::POST('Add/Profile', [AdminController::class,'AddProfile'])->name('add.profile');
//     //     Route::post('Add/Money', [AdminController::class,'AddMoney'])->name('add.money');
//     //     Route::get('TransferHistory', [AdminController::class,'transferHistory'])->name('admin.transferHistory');
//     //     Route::get('Delete/Transaction/{id}', [AdminController::class,'deleteTransaction'])->name('admin.delete.transaction');
//     //     Route::get('/Agents/', [AdminController::class,'adminAgentDashboard'])->name('admin.agent.dashboard');

//     //     Route::get('ViewBalanceHistory/{id}', [BalanaceController::class,'viewBalanceHistory'])->name('view.balance.history');
//     //     Route::post('UpdateBalanceHistory', [BalanaceController::class,'updateBalanceHistory'])->name('update.balance.history');

//     // });

//     // Route::prefix('AdminServices')->group(function () {
//     //     Route::get('/countryData', [AdminController::class,'countryData'])->name('admin.transfer');
//     //     Route::post('utilityBillTransfer', [AdminController::class,'utilityBillTransaction'])->name('admin.transaction.utility');
//     //     Route::post('Transfer', [AdminController::class,'transferTopUp'])->name('admin.transaction');
//     // });

//     Route::prefix('PaymentGateWay')->group(function () {
//         Route::post('pay', [PaypalController::class, 'pay'])->name('payment');
//         Route::get('success', [PaypalController::class, 'success']);
//         Route::get('error', [PaypalController::class, 'error']);

    });
    Route::GET('logout', [AuthController::class, 'destroy'])->name('logout');
});
