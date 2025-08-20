<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DingConnectController;
use App\Http\Controllers\BalanaceController;
use App\Http\Controllers\AuthForgotPasswordController;
use App\Http\Controllers\PaymentGateway\PaypalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function () {
    return view('welcome');
})->name('/');

Route::get('/login',[AuthController::class,'view_login'])->name('login');
Route::post('/loginProcess',[AuthController::class,'Login'])->name('login.process');
Route::get('/RegistrationPage',[AuthController::class,'createregistration'])->name('create.registration');
Route::post('/Registration',[AuthController::class,'Registration'])->name('register');
Route::get('/ForgetPassword',[AuthController::class,'forget_view'])->name('forget');
Route::post('/sendResetLink', [AuthForgotPasswordController::class,'sendResetLinkEmail'])->name('password.email');
Route::get('/ResetPassword', [AuthForgotPasswordController::class,'ResetPassword'])->name('reset.password');
Route::post('/ResetPasswordGenerate', [AuthForgotPasswordController::class,'ResetPasswordGenerate'])->name('reset.password.process');
Route::post('/ContactUsEmail', [ContactUsController::class,'ContactUs'])->name('contact.us');

Route::middleware('auth')->group(function(){
    Route::get('/user', [AuthController::class, 'index'])->name('home');
    Route::get('/regions/', [DingConnectController::class,'getregions']);
    Route::get('/product/', [DingConnectController::class,'getproduct']);
    Route::get('/provider/', [DingConnectController::class,'getprovider']);
    Route::get('/getElectricityProvider/', [DingConnectController::class,'getElectricityProvider']);
    Route::get('/utility/', [DingConnectController::class,'utility']);
    Route::post('/estimate', [DingConnectController::class, 'EstimatePrices']);


    Route::middleware(['checkAgent'])->group(function () {
        Route::get('paypal', [PaypalController::class, 'index'])->name('pay');
        Route::post('pay', [PaypalController::class, 'pay'])->name('payment');
        Route::get('success', [PaypalController::class, 'success'])->name('success');;
        Route::get('error', [PaypalController::class, 'error'])->name('error');

    Route::get('/Dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/profile', [UserController::class, 'index'])->name('user.profile');
    // Route::post('/Password', [UserController::class, 'UpdatePassword'])->name('update.password');
    Route::post('/PhoneNumber', [UserController::class, 'UpdatePhoneNumber'])->name('update.phoneNumber');
    Route::post('/UpdateProfilePicture', [UserController::class, 'updateProfilePicture'])->name('update.profile.picture');

    Route::post('/Transaction', [UserController::class, 'transaction'])->name('user.transaction');
    Route::post('/utilityBillTransaction', [UserController::class, 'utilityBillTransaction'])->name('user.transaction.utility');
    Route::get('/Transfer', [UserController::class, 'transfer'])->name('user.transfer');
    Route::get('/TransferHistory', [UserController::class, 'transferHistory'])->name('user.transfer.history');
    // Route::get('Transaction/{id}', [UserController::class,'DeleteTransaction'])->name('delete.transaction');
    Route::get('ViewTransaction/{id}', [UserController::class,'ViewTransaction'])->name('view.transaction');
    Route::get('/Ticketing', [UserController::class, 'ticketing'])->name('user.ticketing');
    Route::get('/HotelBooking', [UserController::class, 'hotelbooking'])->name('user.hotelbooking');
    Route::get('/UtilityBill', [UserController::class, 'utilitybill'])->name('user.ulilitiesbill');
    Route::post('/ticket', [UserController::class, 'ticket'])->name('ticket');
    Route::post('/company_info', [ProfileController::class, 'shopCompanyInfo'])->name('update.shopCompanyInfo');
    Route::get('/balance', [UserController::class, 'BalanceHistory'])->name('user.BalanceHistory');
    Route::get('/addSubAgent', [UserController::class, 'AddSubAgent'])->name('user.add.sub.agent');
    Route::post('/addSubAgent/store', [UserController::class, 'StoreSubAgent'])->name('user.sub.agent.store');

});
    Route::middleware(['checkAdmin'])->group(function () {
    Route::get('/AdminDashboard', [AdminController::class,'index'])->name('admin.dashboard');
    Route::get('edit/profile/{id}', [AdminController::class,'EditProfile'])->name('edit.profile');
    Route::get('edit/agent/{id}', [AdminController::class,'EditAgentProfile'])->name('edit.AgentProfile');
    Route::post('edit/agent', [AdminController::class,'UpdateAgentProfile'])->name('admin.agent.profile.update');
    Route::get('delete/profile/{id}', [AdminController::class,'DeleteProfile'])->name('delete.profile');
    Route::get('/admin/profile', [AdminController::class,'profile'])->name('admin.profile');
    Route::POST('add/profile', [AdminController::class,'AddProfile'])->name('add.profile');
    Route::post('add/money', [AdminController::class,'AddMoney'])->name('add.money');
    Route::get('AdminTransferHistory', [AdminController::class,'transferHistory'])->name('admin.transferHistory');
    Route::get('AdminTransaction/{id}', [AdminController::class,'deleteTransaction'])->name('admin.delete.transaction');
    // Route::get('AdminTransfer', [AdminController::class,'transfer'])->name('admin.transfer');
    // Route::get('AdminUtilityBill', [AdminController::class,'utilityBill'])->name('admin.ulilitiesbill');
    // Route::post('AdminUtilityTransaction', [AdminController::class,'utilityBillTransaction'])->name('admin.transaction.utility');
    // Route::post('AdminTransaction', [AdminController::class,'transaction'])->name('admin.transaction');
    Route::get('Admin/ViewTransaction/{id}', [AdminController::class,'ViewTransaction'])->name('view.transaction.admin');
    Route::get('AdminViewBalanceHistory/{id}', [BalanaceController::class,'viewBalanceHistory'])->name('view.balance.history');
    Route::post('AdminUpdateBalanceHistory', [BalanaceController::class,'updateBalanceHistory'])->name('update.balance.history');
    Route::get('/filter-month', [AdminController::class,'filterByMonth'])->name('filter-month');
    Route::get('/agents/', [AdminController::class,'adminAgentDashboard'])->name('admin.agent.dashboard');
    Route::get('/report/', [AdminController::class,'report'])->name('admin.report');
    Route::post('/report/', [AdminController::class,'getReport'])->name('admin.getReport');
    Route::get('/admin-dashboard/', [AdminController::class,'AdminDashboard'])->name('admin.info.dashboard');
    Route::get('/admin-agents-info/{id}', [AdminController::class,'viewAdminAgentsInfo'])->name('view.admin.agents.history');
    });
    // Route::middleware(['checkAgent'])->group(function () {
    // Route::get('/profile-edit/{id}', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile-update/{id}', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile-delete/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');

//  });
    Route::GET('logout', [AuthController::class, 'destroy'])->name('logout');

});
