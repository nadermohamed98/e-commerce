<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('header',[HeaderController::class,'getHeader']);

Route::group(['prefix' => 'products'],function(){
    Route::get('',[ProductController::class,'pagination']);
    Route::post('{id}/favorite',[ProductController::class,'addToFav']);
    Route::delete('{id}/favorite',[ProductController::class,'removeToFav']);
});

Route::group(['prefix' => 'categories'],function(){
    Route::get('',[CategoryController::class,'pagination']);
});