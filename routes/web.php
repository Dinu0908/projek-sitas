<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Route as RoutingRoute;

//Route::get('/', function () {
    //return view('welcome');
//});
Route::view( '/', "homepage");
Route::view( '/tentang_saya', "aboutme");
Route::resource('/location', LocationController::class);
Route::resource('/condition', ConditionController::class);
