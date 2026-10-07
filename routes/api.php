<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CollectionManagementController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\CreditInstallmentsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EarningsController;
use App\Http\Controllers\InstallmentTypeController;
use App\Http\Controllers\InstallmentPlanController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CashBoxController;
use App\Http\Controllers\CashTransactionController;
use App\Http\Controllers\SalaryTypeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\SalaryMovementController;
use App\Http\Controllers\SalaryPaymentController;
use App\Http\Controllers\EmployeeLoanController;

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


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('send-email', [AuthController::class, 'sendEmail'])->name("send-email");


Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::group(['middleware' => 'auth:sanctum'], function () {
        Route::get('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);
        Route::put('{user}/change-password', [AuthController::class, 'changePassword']);
    });
});

// Route::get('list-defaulters-clients', [ClientController::class, 'listDefaultersCliente']);


Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::resource('users', UserController::class);
    Route::get('users-by-role', [UserController::class, 'getUsersByRoleName']);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);
    Route::apiResource('clients', ClientController::class);
    Route::get('list-clients', [ClientController::class, 'listAllClients']);
    Route::get('list-defaulters-clients', [ClientController::class, 'listDefaultersCliente']);
    Route::get('list-clients-with-informconf', [ClientController::class, 'listClientsWithDefaulterCredits']);
    Route::post('informconf-payment', [ClientController::class, 'informconfPayment']);
    Route::post('add-client-informconf', [ClientController::class, 'addClientInformconf']);
    Route::apiResource('installment-types', InstallmentTypeController::class);
    Route::apiResource('installment-plans', InstallmentPlanController::class);
    Route::get('amounts-installment-plans', [InstallmentPlanController::class, 'getInstallmentPlans']);
    Route::post('search-installment-plan', [InstallmentPlanController::class, 'searchPlan']);
    Route::post('calculate-adjustment', [InstallmentPlanController::class, 'calculateAdjustment']);
    Route::apiResource('credits', CreditController::class);

    Route::apiResource('payments', PaymentController::class);
    Route::get('payments/cobranza/{id}', [PaymentController::class, 'getCobranzaPayments']);

    Route::post('advance-payments', [PaymentController::class, 'advancePayment']);


    Route::get('cash-transactions', [CashTransactionController::class, 'index']);



    Route::get('payments-portfolio-statistics', [PaymentController::class, 'getPortfolioStatistics']);

    // Cash Box Management Routes
    Route::group(['prefix' => 'cash-box'], function () {
        Route::get('', [CashBoxController::class, 'index']);
        Route::get('info', [CashBoxController::class, 'getCashBoxInfo']);
        Route::post('transaction', [CashBoxController::class, 'registerTransaction']);
        Route::get('transactions', [CashBoxController::class, 'getTransactionHistory']);
        Route::get('statistics', [CashBoxController::class, 'getCashStatistics']);
        Route::post('deposit', [CashBoxController::class, 'registerDeposit']);
        Route::post('withdrawal', [CashBoxController::class, 'registerWithdrawal']);
        Route::get('cobranza', [CashBoxController::class, 'index']);
        Route::get('cobranza/payments/{id}', [CashBoxController::class, 'getCobranzaPayment']);
        Route::post('cobranza/close/{id}', [CashBoxController::class, 'closeCobranza']);
    });

    Route::get('statistics', [DashboardController::class, 'getStatistics']);

    Route::get('earnings', [EarningsController::class, 'index']);

    Route::get('credit-statistics', [CreditController::class, 'getCreditStatistics']);

    // Additional credit routes
    Route::get('credits/client/{clientId}', [CreditController::class, 'getByClient']);
    Route::get('credits/user/{userId}', [CreditController::class, 'getByUser']);

    Route::patch('credits/{credit}/payment', [CreditController::class, 'updatePayment']);

    Route::post('reinvestment-credits', [CreditController::class, 'reinvestmentCredits']);

    Route::get('download-contract', [PDFController::class, 'downloadContract']);

    Route::get('download-user-card', [PDFController::class, 'downloadUserCard']);


    Route::group(['prefix' => 'credit-installments'], function () {
        Route::get('', [CreditInstallmentsController::class, 'index']);
    });


    Route::group(['prefix' => 'collections-management'], function () {
        Route::get('by-date', [CollectionManagementController::class, 'getCollectionsByDate']);
    });

    // Salary module routes
    Route::apiResource('salary-types', SalaryTypeController::class);
    Route::apiResource('salaries', SalaryController::class);

    // Préstamos a empleados (sin interés)
    Route::get('salaries/{salary}/loans', [EmployeeLoanController::class, 'index']);
    Route::post('salaries/{salary}/loans', [EmployeeLoanController::class, 'store']);
    Route::get('employee-loans/{employeeLoan}', [EmployeeLoanController::class, 'show']);
    Route::post('employee-loans/{employeeLoan}/installments', [EmployeeLoanController::class, 'storeInstallment']);

    Route::get('salary-movements', [SalaryMovementController::class, 'index']);
    Route::get('salary-movements/{salaryMovement}', [SalaryMovementController::class, 'show']);
    Route::post('salary-movements', [SalaryMovementController::class, 'store']);

    // Adelantos de salario
    Route::post('salaries/{salary}/advance', [SalaryMovementController::class, 'advance']);

    // Pagos de salario (liquidaciones)
    Route::get('salaries/{salary}/payments', [SalaryPaymentController::class, 'index']);
    Route::post('salaries/{salary}/payments', [SalaryPaymentController::class, 'store']);
    Route::get('salary-payments/{salaryPayment}', [SalaryPaymentController::class, 'show']);
    Route::get('salary-payments/{salaryPayment}/receipt', [PDFController::class, 'downloadSalaryPaymentReceipt']);
});
