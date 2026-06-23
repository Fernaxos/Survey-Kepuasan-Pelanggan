<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login',
[
    AuthController::class,
    'login'
]);

Route::post('/login',
[
    AuthController::class,
    'loginStore'
]);

Route::get('/register',
[
    AuthController::class,
    'register'
]);

Route::post('/register',
[
    AuthController::class,
    'registerStore'
]);

Route::post('/logout',
[
    AuthController::class,
    'logout'
]);

Route::get('/admin/dashboard',
[
    AdminController::class,
    'dashboard'
])->middleware('auth');

Route::get('/customer/dashboard',
[
    CustomerController::class,
    'dashboard'
])->middleware('auth');

Route::get('/admin/customers',
[
    AdminController::class,
    'customers'
])->middleware('auth');

Route::get('/admin/surveys',
[
    AdminController::class,
    'surveys'
])->middleware('auth');

Route::get(
    '/customer/profile',
    [CustomerController::class,'profile']
)->middleware('auth');

Route::post(
    '/customer/profile',
    [CustomerController::class,'saveProfile']
)->middleware('auth');

Route::get(
    '/customer/survey',
    [CustomerController::class,'survey']
)->middleware('auth');

Route::post(
    '/customer/survey',
    [CustomerController::class,'saveSurvey']
)->middleware('auth');

Route::get(
    '/customer/done',
    [CustomerController::class,'done']
)->middleware('auth');

Route::delete(
    '/admin/customers/{id}',
    [AdminController::class,'deleteCustomer']
)->middleware('auth');

Route::delete(
    '/admin/surveys/{id}',
    [AdminController::class,'deleteSurvey']
)->middleware('auth');

Route::get(
    '/admin/customers/{id}/edit',
    [AdminController::class,'editCustomer']
)->middleware('auth');

Route::put(
    '/admin/customers/{id}',
    [AdminController::class,'updateCustomer']
)->middleware('auth');

Route::get(
    '/admin/surveys/{id}/edit',
    [AdminController::class,'editSurvey']
)->middleware('auth');

Route::put(
    '/admin/surveys/{id}',
    [AdminController::class,'updateSurvey']
)->middleware('auth');