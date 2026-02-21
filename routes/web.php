<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\IndexController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});


Route::get("/", [IndexController::class, "index"]);

Route::get("/login", [LoginController::class, "index"]);


Route::post("/login",[LoginController::class, "index"]);

Route::get("/register", [RegisterController::class, "index"]);

Route::post("/register", [RegisterController::class, "index"]);