<?php

use App\Enums\UserRole;
use App\Http\Controllers\ApprovalReimbursementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyDepositController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ReimburseController;
use App\Http\Controllers\ReimbursementMessage as ControllersReimbursementMessage;
use App\Http\Controllers\RoleController;
use App\Models\CompanyDeposit;
use App\Models\Employee;
use App\Models\ReimbursementMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Route untuk login (Public / tidak dilindungi)

Route::post('/login', [AuthController::class, 'login']);

// Route yang DILINDUNGI Sanctum
Route::middleware('auth:sanctum')->group(function () {
    $staff = UserRole::STAFF->value;
    $finance = UserRole::FINANCE->value;
    $admin = UserRole::ADMIN->value;
    // Contoh route ambil data user yang sedang login
    Route::get('/user', function (Request $request) {
        return response()->json(['data' => $request->user()]);
    });


    Route::middleware(["role:$finance,$admin"])->controller(EmployeeController::class)->prefix('employee')->group(function () {
        Route::get('/', 'index');
        Route::post('/save', 'store');
        Route::get('/{id}', 'show');
        Route::post('/{id}', 'update');
        Route::delete('/delete/{id}', 'destroy');
    });
    Route::middleware(["role:$finance,$admin"])->group(function () {
        Route::controller(ControllersReimbursementMessage::class)->prefix('reimbursement-message')->group(function () {
            Route::get('/', 'index');
            Route::get('/{id}', 'show');
        });
    });
    Route::middleware(["role:$admin"])->group(function () {
        Route::controller(ControllersReimbursementMessage::class)->prefix('reimbursement-message')->group(function () {
            Route::post('/save', 'store');
            Route::post('/{id}', 'update');
            Route::delete('/delete/{id}', 'destroy');
        });
    });

    Route::middleware(["role:$finance,$admin"])->controller(ApprovalReimbursementController::class)->prefix('approval-reimbursement')->group(function () {
        Route::get('/', 'index');
        Route::get('/log/{id}', 'logApprovalReimbursement');
        Route::post('/{id}', 'actionApproveOrReject');
        Route::get('/{id}', 'show');
        Route::delete('/delete/{id}', 'destroy');
    });

    Route::middleware(["role:$finance,$admin"])->controller(CompanyDepositController::class)->prefix('deposit')->group(function () {
        Route::get('/', 'index');
        Route::post('/save', 'store');
        Route::get('/{id}', 'show');
        Route::post('/{id}', 'update');
        Route::get('/log/{id}', 'logCompanyDeposit');
        Route::post('/recovery/{id}', 'recoveryDepositById');
        Route::get('/draft/get', 'draftDeposit');
        Route::get('/get/balance-stats', 'getBalanceStats');
        Route::delete('/delete/{id}', 'destroy');
    });



    Route::middleware(["role:$staff"])->controller(EmployeeController::class)->prefix('update-profile')->group(function () {
        Route::post('/', 'updateProfile');
    });


    Route::middleware(["role:$staff,$finance,$admin"])->group(function () {
        Route::controller(ReimburseController::class)->prefix('reimburse')->group(function () {

            Route::get('/detail/{id}', 'show');
            Route::delete('/delete/{id}', 'destroy');
        });
    });
    Route::middleware(["role:$staff"])->group(function () {
        Route::controller(ReimburseController::class)->prefix('reimburse')->group(function () {
            Route::get('/my-reimbursements', 'myReimburse');
            Route::post('/save', 'store');
        });
    });
    Route::middleware(["role:$finance,$admin"])->group(function () {
        Route::controller(ReimburseController::class)->prefix('reimburse')->group(function () {
            Route::get('/', 'index');
            Route::post('/{id}', 'update');
        });
    });


    Route::controller(CategoryController::class)->prefix('category')->group(function () use ($admin, $finance, $staff) {

        Route::middleware(["role:$admin,$finance,$staff"])->group(function () {
            Route::get('/', 'index');
        });

        Route::middleware(["role:$admin"])->group(function () {
            Route::post('/save', 'store');
            Route::get('/{id}', 'show');
            Route::post('/{id}', 'update'); 
            Route::delete('/delete/{id}', 'destroy');
        });
    });
    Route::middleware(["role:$admin"])->controller(ProviderController::class)->prefix('provider')->group(function () {
        Route::get('/', 'index');
        Route::post('/save', 'store');
        Route::get('/{id}', 'show');
        Route::post('/{id}', 'update');
        Route::delete('/delete/{id}', 'destroy');
    });
    Route::middleware(["role:$admin"])->controller(RoleController::class)->prefix('role')->group(function () {
        Route::get('/', 'index');
        Route::post('/save', 'store');
        Route::get('/{id}', 'show');
        Route::post('/{id}', 'update');
        Route::delete('/delete/{id}', 'destroy');
    });





    // Tambahkan route CRUD atau API lainnya di sini...

});
