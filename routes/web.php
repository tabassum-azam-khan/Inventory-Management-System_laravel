<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\LoginController;
use App\Http\Controllers\Dashboard\LogoutController;
use App\Http\Controllers\Dashboard\SignupController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Routing\Route as RoutingRoute;

// Web routes

Route::get('/',[HomeController::class,'index']);
Route::get('/login',[LoginController::class,'index']);
Route::get('/logout',[LogoutController::class,'index']);
Route::get('/signup',[SignupController::class,'index']);
Route::get('/user',[UserController::class,'index']);
Route::get('/product',[ProductController::class,'index']);
