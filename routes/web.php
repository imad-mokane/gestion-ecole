<?php

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;




Route::post("register",[AuthController::class, "store"])->name("register");
Route::get("register",[AuthController::class, 'register']);
Route::get("login",[AuthController::class, "login"])->name("login");
Route::post("login",[AuthController::class, "auth"])->name("auth");

Route::get('/dashboard',[DashboardController::class, 'dashboard'])->middleware('auth')->name("dashboard");
Route::resource('sectors',SectorController::class)->middleware('auth');
Route::resource('schools',SchoolController::class)->middleware('auth');
Route::resource('students',StudentController::class)->middleware('auth');
Route::post('/logout',[AuthController::class, "logout"])->name("logout");

Route::get('/api/chart-data/{days}', [DashboardController::class, 'getChartData']);

Route::fallback(function () {
    return view('auth.404');
});

Route::get('lang/{locale}', function ($locale) {
    app::setLocale($locale);
    Session::put('locale', $locale);
    
    return redirect()->back();
})->name('lang.switch');