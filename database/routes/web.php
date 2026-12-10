<?php
use App\Http\Controllers\{AuthController, ClientController, DeviceController, OrderController, ProductController, FinanceController, DocController, UserController};
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthController::class,'show'])->name('login')->middleware('guest');
Route::post('login', [AuthController::class,'login']);

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class,'logout'])->name('logout');
    Route::redirect('/', '/orders');
    foreach (['clients'=>ClientController::class, 'devices'=>DeviceController::class, 'orders'=>OrderController::class, 'products'=>ProductController::class, 'finance'=>FinanceController::class, 'docs'=>DocController::class, 'users'=>UserController::class] as $uri => $c) {
        Route::resource($uri, $c)->except('show');
    }
});
